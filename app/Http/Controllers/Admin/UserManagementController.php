<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PemilikTempatWisata;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class UserManagementController extends Controller
{
    /**
     * Display a filterable list of all platform users.
     */
    public function index(Request $request)
    {
        $rawRole = strtolower(trim((string) $request->query('role', '')));
        if ($rawRole === 'ptw') {
            $rawRole = 'pemilik';
        }
        $role = in_array($rawRole, ['wisatawan', 'pemilik', 'admin'], true) ? $rawRole : null;

        $rawStatus = strtolower(trim((string) $request->query('status', '')));
        $status = in_array($rawStatus, ['aktif', 'suspended'], true) ? $rawStatus : null;

        $rawSearch = trim((string) $request->query('search', ''));
        $search = $rawSearch !== '' ? $rawSearch : null;

        $query = User::query()
            ->orderBy('created_at', 'desc')
            ->orderBy('id_user', 'desc');

        if ($role !== null) {
            if ($role === 'pemilik') {
                $query->whereIn('role', ['ptw', 'pemilik']);
            } else {
                $query->where('role', $role);
            }
        }

        if ($status === 'suspended') {
            $query->where('status', 'suspended');
        } elseif ($status === 'aktif') {
            $query->where(function ($q) {
                $q->where('status', 'aktif')
                    ->orWhereNull('status')
                    ->orWhere('status', '');
            });
        }

        if ($search !== null) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        $totalUsers = User::count();
        $suspendedUsers = User::where('status', 'suspended')->count();
        $activeUsers = User::where(function ($q) {
            $q->where('status', 'aktif')
                ->orWhereNull('status')
                ->orWhere('status', '');
        })->count();

        $roleCounts = [
            'semua'     => $totalUsers,
            'wisatawan' => User::where('role', 'wisatawan')->count(),
            'pemilik'   => User::whereIn('role', ['ptw', 'pemilik'])->count(),
            'admin'     => User::where('role', 'admin')->count(),
        ];

        return view('admin.users.index', compact(
            'users',
            'role',
            'status',
            'search',
            'totalUsers',
            'activeUsers',
            'suspendedUsers',
            'roleCounts'
        ));
    }

    /**
     * Block / suspend a user account with a mandatory reason.
     */
    public function blockUser(Request $request, $id)
    {
        $user = User::where('id_user', $id)->firstOrFail();

        if ((int) $user->id_user === (int) auth()->id()) {
            return back()->with('error', 'Anda tidak dapat memblokir akun Anda sendiri.');
        }

        $alasan = is_string($request->input('alasan_pemblokiran'))
            ? trim($request->input('alasan_pemblokiran'))
            : $request->input('alasan_pemblokiran');

        $validator = Validator::make(
            ['alasan_pemblokiran' => $alasan],
            ['alasan_pemblokiran' => 'required|string|min:10'],
            [
                'alasan_pemblokiran.required' => 'Alasan pemblokiran wajib diisi.',
                'alasan_pemblokiran.string'   => 'Alasan pemblokiran harus berupa teks yang valid.',
                'alasan_pemblokiran.min'      => 'Alasan pemblokiran minimal 10 karakter.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), [
                    'block_user_id'   => (int) $user->id_user,
                    'block_user_name' => $user->name,
                ]));
        }

        $user->status = 'suspended';
        $user->alasan_pemblokiran = $alasan;
        $user->save();

        return back()->with('success', 'Akun "' . $user->name . '" telah ditangguhkan.');
    }

    /**
     * Lift a suspension and restore the user to active status.
     */
    public function unblockUser($id)
    {
        $user = User::where('id_user', $id)->firstOrFail();
        $user->status = 'aktif';
        $user->alasan_pemblokiran = null;
        $user->save();

        return back()->with('success', 'Akun "' . $user->name . '" telah dipulihkan.');
    }

    /**
     * Show user detail page with role-specific summary and real session logs.
     */
    public function show($id)
    {
        $user = User::where('id_user', $id)->firstOrFail();
        $normalizedRole = strtolower(trim((string) $user->role));

        $pemilik = null;
        $wisatawan = null;
        $administrator = null;

        if (in_array($normalizedRole, ['pemilik', 'ptw'], true) && Schema::hasTable('pemilik_tempat_wisata')) {
            $pemilik = $user->pemilikTempatWisata;
        } elseif ($normalizedRole === 'wisatawan' && Schema::hasTable('wisatawan')) {
            $wisatawan = $user->wisatawan;
        } elseif ($normalizedRole === 'admin' && Schema::hasTable('administrator')) {
            $administrator = $user->administrator;
        }

        $phoneNumber = '-';
        if (Schema::hasColumn('users', 'no_hp') && filled($user->getAttribute('no_hp'))) {
            $phoneNumber = trim((string) $user->getAttribute('no_hp'));
        } elseif ($pemilik && filled($pemilik->getAttribute('nomor_telepon'))) {
            $phoneNumber = trim((string) $pemilik->getAttribute('nomor_telepon'));
        } elseif ($wisatawan && filled($wisatawan->getAttribute('nomor_telepon'))) {
            $phoneNumber = trim((string) $wisatawan->getAttribute('nomor_telepon'));
        }

        $roleSummary = $this->buildRoleSummary($user, $normalizedRole, $pemilik, $wisatawan, $administrator);
        $mappedSessions = $this->loadUserSessions($user);

        return view('admin.users.show', compact(
            'user',
            'normalizedRole',
            'phoneNumber',
            'roleSummary',
            'mappedSessions'
        ));
    }

    /**
     * Build safe role-specific summary metrics using only existing tables/columns.
     *
     * @return array<string, mixed>
     */
    private function buildRoleSummary(User $user, string $normalizedRole, $pemilik, $wisatawan, $administrator): array
    {
        if (in_array($normalizedRole, ['pemilik', 'ptw'], true)) {
            $jumlahDestinasi = 0;
            $destinasiDisetujui = 0;

            if ($pemilik && Schema::hasTable('tempat_wisata')) {
                $jumlahDestinasi = $pemilik->tempatWisata()->count();
                if (Schema::hasColumn('tempat_wisata', 'status')) {
                    $destinasiDisetujui = $pemilik->tempatWisata()
                        ->whereIn('status', ['approved', 'disetujui'])
                        ->count();
                }
            }

            return [
                'type'                => 'pemilik',
                'has_profile'         => $pemilik !== null,
                'nama_organisasi'     => $this->displayOrDash($pemilik?->getAttribute('nama_organisasi')),
                'jabatan'             => $this->displayOrDash($pemilik?->getAttribute('jabatan')),
                'alamat_bisnis'       => $this->displayOrDash($pemilik?->getAttribute('alamat_bisnis')),
                'status_verifikasi'   => $pemilik ? PemilikTempatWisata::statusMeta($pemilik->getAttribute('status_akun')) : null,
                'jumlah_destinasi'    => $jumlahDestinasi,
                'destinasi_disetujui' => $destinasiDisetujui,
            ];
        }

        if ($normalizedRole === 'wisatawan') {
            $hasSaldo = Schema::hasColumn('users', 'saldo');
            $saldo = $hasSaldo ? (int) ($user->getAttribute('saldo') ?? 0) : null;

            $jumlahTransaksi = 0;
            $transaksiBerhasil = 0;

            if ($wisatawan && Schema::hasTable('transaksi')) {
                $jumlahTransaksi = $wisatawan->transaksi()->count();
                if (Schema::hasColumn('transaksi', 'status_transaksi')) {
                    $transaksiBerhasil = $wisatawan->transaksi()
                        ->whereIn('status_transaksi', ['berhasil', 'paid'])
                        ->count();
                }
            }

            return [
                'type'               => 'wisatawan',
                'has_profile'        => $wisatawan !== null,
                'has_saldo'          => $hasSaldo,
                'saldo'              => $saldo,
                'jumlah_transaksi'   => $jumlahTransaksi,
                'transaksi_berhasil' => $transaksiBerhasil,
                'kota_asal'          => $this->displayOrDash($wisatawan?->getAttribute('kota_asal')),
                'alamat'             => $this->displayOrDash($wisatawan?->getAttribute('alamat')),
            ];
        }

        if ($normalizedRole === 'admin') {
            return [
                'type'        => 'admin',
                'has_profile' => $administrator !== null,
                'nip'         => $this->displayOrDash($administrator?->getAttribute('nip')),
                'jabatan'     => $this->displayOrDash($administrator?->getAttribute('jabatan') ?? 'Administrator'),
                'unit_portal' => 'Dinas Pariwisata dan Kebudayaan · Admin Portal',
            ];
        }

        return [
            'type'        => 'other',
            'has_profile' => false,
            'bio'         => $this->displayOrDash($user->getAttribute('bio')),
        ];
    }

    /**
     * Load real login sessions from the sessions table safely.
     */
    private function loadUserSessions(User $user)
    {
        if (!Schema::hasTable('sessions')) {
            return collect();
        }

        $sessions = DB::table('sessions')
            ->where('user_id', $user->id_user)
            ->orderBy('last_activity', 'desc')
            ->get();

        $currentSessionId = session()->getId();
        $isViewingOwnAccount = (int) auth()->id() === (int) $user->id_user;
        $now = time();
        $lifetimeSeconds = (int) config('session.lifetime', 120) * 60;

        return $sessions->map(function ($session) use ($currentSessionId, $isViewingOwnAccount, $now, $lifetimeSeconds) {
            $agentInfo = $this->parseAgent($session->user_agent ?? null);
            $lastActivity = (int) ($session->last_activity ?? 0);
            $isCurrent = $isViewingOwnAccount && ($session->id === $currentSessionId);
            $isActive = $isCurrent || ($lastActivity > 0 && ($now - $lastActivity) <= $lifetimeSeconds);

            return (object) [
                'id'            => $session->id,
                'ip_address'    => $this->displayOrDash($session->ip_address ?? null),
                'device'        => $agentInfo['os'] . ' - ' . $agentInfo['browser'],
                'last_activity' => $lastActivity > 0
                    ? Carbon::createFromTimestamp($lastActivity)
                        ->setTimezone('Asia/Jakarta')
                        ->format('d M Y, H:i') . ' WIB'
                    : '-',
                'is_current'    => $isCurrent,
                'is_active'     => $isActive,
            ];
        });
    }

    /**
     * Parse User Agent into OS and Browser labels (consistent with AdminProfileController).
     *
     * @return array{browser: string, os: string}
     */
    private function parseAgent(?string $userAgent): array
    {
        if (empty($userAgent)) {
            return ['browser' => 'Unknown', 'os' => 'Unknown'];
        }

        $browser = 'Unknown Browser';
        $os = 'Unknown OS';

        if (preg_match('/Windows/i', $userAgent)) {
            $os = 'Windows';
        } elseif (preg_match('/iPhone|iPad/i', $userAgent)) {
            $os = 'iOS';
        } elseif (preg_match('/Macintosh|Mac OS X/i', $userAgent)) {
            $os = 'macOS';
        } elseif (preg_match('/Android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $os = 'Linux';
        }

        if (preg_match('/Edg/i', $userAgent)) {
            $browser = 'Edge';
        } elseif (preg_match('/OPR|Opera/i', $userAgent)) {
            $browser = 'Opera';
        } elseif (preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Safari/i', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $browser = 'Firefox';
        }

        return [
            'browser' => $browser,
            'os'      => $os,
        ];
    }

    /**
     * Return trimmed string or '-' fallback when empty.
     */
    private function displayOrDash($value): string
    {
        $trimmed = trim((string) ($value ?? ''));

        return $trimmed !== '' ? $trimmed : '-';
    }
}
