<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Administrator;
use App\Support\MediaUrl;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminProfileController extends Controller
{
    /**
     * Tampilkan halaman profil administrator.
     */
    public function index()
    {
        $user = Auth::user();

        // Pastikan relasi administrator terbuat jika belum ada
        $admin = $user->administrator;
        if (!$admin) {
            $admin = new Administrator();
            $admin->id_user = $user->id_user;
            $admin->jabatan = 'Administrator';
            $admin->nip = '-';
            $admin->save();
        }

        // Ambil data session log dari tabel sessions
        $sessions = DB::table('sessions')
            ->where('user_id', $user->id_user)
            ->orderBy('last_activity', 'desc')
            ->get();

        // Map session data untuk tampilan tabel log sesi
        $mappedSessions = $sessions->map(function ($session) {
            $agentInfo = $this->parseAgent($session->user_agent);

            $location = 'Bandung, Indonesia';
            if ($session->ip_address === '127.0.0.1' || $session->ip_address === '::1') {
                $location = 'Localhost (Internal)';
            }

            return (object) [
                'id' => $session->id,
                'ip_address' => $session->ip_address,
                'device' => $agentInfo['os'] . ' - ' . $agentInfo['browser'],
                'location' => $location,
                'login_time' => Carbon::createFromTimestamp($session->last_activity)
                    ->setTimezone('Asia/Jakarta')
                    ->format('d M Y, H:i'),
                'is_current' => $session->id === session()->getId(),
            ];
        });

        return view('admin.profil', compact('user', 'admin', 'mappedSessions'));
    }

    /**
     * Perbarui data identitas dan kepegawaian administrator.
     * Email bersifat read-only sehingga tetap mempertahankan $user->email yang ada.
     */
    public function update(Request $request)
    {
        $input = [
            'name'        => is_string($request->input('name')) ? trim($request->input('name')) : $request->input('name'),
            'nip'         => is_string($request->input('nip')) ? trim($request->input('nip')) : $request->input('nip'),
            'jabatan'     => is_string($request->input('jabatan')) ? trim($request->input('jabatan')) : $request->input('jabatan'),
            'foto_profil' => $request->file('foto_profil'),
        ];

        $validator = Validator::make($input, [
            'name'        => ['required', 'string', 'max:255'],
            'nip'         => ['required', 'string', 'max:255'],
            'jabatan'     => ['required', 'string', 'max:255'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'name.max'          => 'Nama lengkap maksimal 255 karakter.',
            'nip.required'      => 'NIP (Nomor Induk Pegawai) wajib diisi.',
            'nip.max'           => 'NIP maksimal 255 karakter.',
            'jabatan.required'  => 'Jabatan wajib diisi.',
            'jabatan.max'       => 'Jabatan maksimal 255 karakter.',
            'foto_profil.image' => 'Foto profil harus berupa file gambar yang valid.',
            'foto_profil.mimes' => 'Foto profil harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto_profil.max'   => 'Ukuran foto profil maksimal 5 MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.profil.index')
                ->withErrors($validator)
                ->withInput($request->except(['foto_profil']));
        }

        $user = Auth::user();

        // Perbarui nama lengkap (email dipertahankan read-only)
        $user->name = $input['name'];

        // Simpan foto profil ke storage/app/public/foto_profil & mirror ke public/foto_profil agar bebas 404 di Kroombox
        if ($request->hasFile('foto_profil')) {
            $oldPhoto = $user->foto_profil;
            $user->foto_profil = MediaUrl::storePublicFile($request->file('foto_profil'), 'foto_profil');

            if ($oldPhoto) {
                MediaUrl::deletePublicFile($oldPhoto, ['uploads/profile', 'profile_photos', 'foto_profil']);
            }
        }

        $user->save();

        // Perbarui data kepegawaian administrator
        $admin = $user->administrator;
        if (!$admin) {
            $admin = new Administrator();
            $admin->id_user = $user->id_user;
        }
        $admin->nip = $input['nip'];
        $admin->jabatan = $input['jabatan'];
        $admin->save();

        return redirect()->route('admin.profil.index')
            ->with('success', 'Data identitas dan kepegawaian profil berhasil diperbarui!');
    }

    /**
     * Perbarui password administrator dengan verifikasi Hash::check.
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password_lama' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password_lama.required'  => 'Password lama wajib diisi.',
            'password_baru.required'  => 'Password baru wajib diisi.',
            'password_baru.min'       => 'Password baru minimal harus terdiri dari 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.profil.index')
                ->withErrors($validator);
        }

        $user = Auth::user();

        if (!Hash::check($request->input('password_lama'), $user->password)) {
            return redirect()->route('admin.profil.index')
                ->withErrors(['password_lama' => 'Password lama tidak cocok.']);
        }

        if (Hash::check($request->input('password_baru'), $user->password)) {
            return redirect()->route('admin.profil.index')
                ->withErrors(['password_baru' => 'Password baru tidak boleh sama dengan password lama.']);
        }

        $user->password = Hash::make($request->input('password_baru'));
        $user->save();

        return redirect()->route('admin.profil.index')
            ->with('success', 'Password berhasil diperbarui!');
    }

    /**
     * Logout dari semua sesi perangkat lain.
     */
    public function logoutOtherDevices(Request $request)
    {
        $user = Auth::user();

        DB::table('sessions')
            ->where('user_id', $user->id_user)
            ->where('id', '!=', session()->getId())
            ->delete();

        return redirect()->route('admin.profil.index')
            ->with('success', 'Berhasil keluar dari semua perangkat lain!');
    }

    /**
     * Parse User Agent menjadi format OS dan Browser.
     */
    private function parseAgent($userAgent)
    {
        if (empty($userAgent)) {
            return ['browser' => 'Unknown', 'os' => 'Unknown'];
        }

        $browser = 'Unknown Browser';
        $os = 'Unknown OS';

        if (preg_match('/Windows/i', $userAgent)) {
            $os = 'Windows';
        } elseif (preg_match('/Macintosh|Mac OS X/i', $userAgent)) {
            $os = 'macOS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $os = 'Linux';
        } elseif (preg_match('/Android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/iPhone|iPad/i', $userAgent)) {
            $os = 'iOS';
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
            'os' => $os,
        ];
    }
}
