<?php

namespace App\Http\Controllers\Ptw;

use App\Http\Controllers\Controller;
use App\Models\PemilikTempatWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PtwProfileController extends Controller
{
    /**
     * Display the profile and security management page.
     */
    public function index()
    {
        $user = Auth::user();
        $ptw  = $user->pemilikTempatWisata;

        $profileForm = [
            'name'            => $this->sanitizeForDisplay($user->name),
            'nomor_telepon'   => $this->sanitizeForDisplay($ptw?->nomor_telepon),
            'nama_organisasi' => $this->sanitizeForDisplay($ptw?->nama_organisasi),
            'alamat_bisnis'   => $this->sanitizeForDisplay($ptw?->alamat_bisnis),
        ];

        $statusInfo = $this->resolveStatusInfo($ptw?->status_akun);
        $alasanPenolakan = $this->sanitizeForDisplay($ptw?->alasan_penolakan ?: $ptw?->catatan_revisi);

        $fotoProfilUrl = $this->resolveProfilePhotoUrl($user->foto_profil);
        $logoInstansiUrl = $this->resolveLogoUrl($ptw?->foto_organisasi);

        return view('ptw.profil', compact(
            'user',
            'ptw',
            'profileForm',
            'statusInfo',
            'alasanPenolakan',
            'fotoProfilUrl',
            'logoInstansiUrl'
        ));
    }

    /**
     * Update personal and business profile information.
     */
    public function updateProfile(Request $request)
    {
        $rawPhone = $request->input('nomor_telepon');
        $trimmedPhone = is_string($rawPhone) ? trim($rawPhone) : $rawPhone;

        $input = [
            'name'            => is_string($request->input('name')) ? trim($request->input('name')) : $request->input('name'),
            'nomor_telepon'   => $trimmedPhone === '' ? null : $trimmedPhone,
            'nama_organisasi' => is_string($request->input('nama_organisasi')) ? trim($request->input('nama_organisasi')) : $request->input('nama_organisasi'),
            'alamat_bisnis'   => is_string($request->input('alamat_bisnis')) ? trim($request->input('alamat_bisnis')) : $request->input('alamat_bisnis'),
            'logo'            => $request->file('logo'),
            'foto_profil'     => $request->file('foto_profil'),
        ];

        $validator = Validator::make($input, [
            'name'            => ['required', 'string', 'max:255', 'not_regex:/^-+$/'],
            'nomor_telepon'   => ['nullable', 'bail', 'string', 'regex:/^[0-9]+$/', 'digits_between:9,15'],
            'nama_organisasi' => ['required', 'string', 'max:255', 'not_regex:/^-+$/'],
            'alamat_bisnis'   => ['required', 'string', 'max:500', 'not_regex:/^-+$/'],
            'logo'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'], // max 10 MB
            'foto_profil'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],  // max 5 MB
        ], [
            'name.required'                => 'Nama lengkap wajib diisi.',
            'name.max'                     => 'Nama lengkap maksimal 255 karakter.',
            'name.not_regex'               => 'Nama lengkap tidak boleh hanya diisi tanda "-".',
            'nomor_telepon.regex'          => 'Nomor telepon hanya boleh berisi angka.',
            'nomor_telepon.digits_between' => 'Nomor telepon harus terdiri dari 9 hingga 15 digit.',
            'nama_organisasi.required'     => 'Nama tempat wisata / instansi wajib diisi.',
            'nama_organisasi.max'          => 'Nama tempat wisata / instansi maksimal 255 karakter.',
            'nama_organisasi.not_regex'    => 'Nama tempat wisata / instansi tidak boleh hanya diisi tanda "-".',
            'alamat_bisnis.required'       => 'Alamat lokasi fisik wajib diisi.',
            'alamat_bisnis.max'            => 'Alamat lokasi fisik maksimal 500 karakter.',
            'alamat_bisnis.not_regex'      => 'Alamat lokasi fisik tidak boleh hanya diisi tanda "-".',
            'logo.image'                   => 'Logo instansi harus berupa file gambar yang valid.',
            'logo.mimes'                   => 'Logo instansi harus berformat JPG, JPEG, PNG, atau WEBP.',
            'logo.max'                     => 'Ukuran logo instansi maksimal 10 MB.',
            'foto_profil.image'            => 'Foto profil harus berupa file gambar yang valid.',
            'foto_profil.mimes'            => 'Foto profil harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto_profil.max'              => 'Ukuran foto profil maksimal 5 MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('ptw.profil.index')
                ->withErrors($validator)
                ->withInput($request->except(['logo', 'foto_profil']));
        }

        $user = Auth::user();
        $ptw  = $user->pemilikTempatWisata;

        if (!$ptw) {
            $ptw = new PemilikTempatWisata([
                'id_user'     => $user->id_user,
                'status_akun' => 'pending',
            ]);
        }

        // ── User-table fields ─────────────────────────────────────────────
        $user->name = $input['name'];

        // Secure profile photo upload → stored in storage/app/public/foto_profil
        if ($request->hasFile('foto_profil')) {
            $oldPhoto = $user->foto_profil;
            $user->foto_profil = $request->file('foto_profil')->store('foto_profil', 'public');

            if ($oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
            }
        }

        $user->save();

        // ── PTW-table fields ──────────────────────────────────────────────
        // nomor_telepon lives on pemilik_tempat_wisata (not users)
        $ptw->nomor_telepon   = $input['nomor_telepon'];
        $ptw->nama_organisasi = $input['nama_organisasi'];
        $ptw->alamat_bisnis   = $input['alamat_bisnis'];

        // Organization logo upload (public/images/logos)
        if ($request->hasFile('logo')) {
            $logoDir = public_path('images/logos');
            File::ensureDirectoryExists($logoDir);

            $oldLogo   = $ptw->foto_organisasi;
            $file      = $request->file('logo');
            $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'png');
            $filename  = time() . '_' . Str::lower(Str::random(6)) . '_logo.' . $extension;

            $file->move($logoDir, $filename);
            $ptw->foto_organisasi = 'images/logos/' . $filename;

            if (
                $oldLogo
                && str_starts_with(strtolower($oldLogo), 'images/logos/')
                && str_contains(basename($oldLogo), '_logo.')
            ) {
                $oldLogoPath = public_path($oldLogo);
                if (File::isFile($oldLogoPath)) {
                    File::delete($oldLogoPath);
                }
            }
        }

        $ptw->save();

        return redirect()->route('ptw.profil.index')
            ->with('success', 'Profil dan data instansi berhasil diperbarui!');
    }

    /**
     * Change the account password.
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => ['required', 'string'],
            'new_password'     => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required'     => 'Password baru wajib diisi.',
            'new_password.min'          => 'Password baru minimal harus terdiri dari 8 karakter.',
            'new_password.confirmed'    => 'Konfirmasi password baru tidak cocok.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('ptw.profil.index')->withErrors($validator);
        }

        $user = Auth::user();
        if (!Hash::check($request->input('current_password'), $user->password)) {
            return redirect()->route('ptw.profil.index')
                ->withErrors(['current_password' => 'Password lama tidak cocok.']);
        }

        if (Hash::check($request->input('new_password'), $user->password)) {
            return redirect()->route('ptw.profil.index')
                ->withErrors(['new_password' => 'Password baru tidak boleh sama dengan password lama.']);
        }

        $user->password = Hash::make($request->input('new_password'));
        $user->save();

        return redirect()->route('ptw.profil.index')
            ->with('success', 'Password berhasil diperbarui!');
    }

    /**
     * Convert empty values or literal "-" placeholders to empty strings for form display.
     */
    private function sanitizeForDisplay(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        $trimmed = trim($value);
        if ($trimmed === '' || preg_match('/^-+$/', $trimmed)) {
            return '';
        }

        return $trimmed;
    }

    /**
     * Normalize PTW verification status into consistent label and badge metadata.
     */
    private function resolveStatusInfo(?string $rawStatus): array
    {
        $status = strtolower(trim((string) ($rawStatus ?? 'pending')));

        if (in_array($status, ['disetujui', 'approved', 'verified'], true)) {
            return [
                'key'   => 'disetujui',
                'label' => 'Disetujui',
                'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'icon'  => 'fa-check-circle text-emerald-600',
            ];
        }

        if (in_array($status, ['ditolak', 'rejected'], true)) {
            return [
                'key'   => 'ditolak',
                'label' => 'Ditolak',
                'class' => 'bg-rose-50 text-rose-700 border-rose-200',
                'icon'  => 'fa-times-circle text-rose-600',
            ];
        }

        return [
            'key'   => 'pending',
            'label' => 'Menunggu Verifikasi',
            'class' => 'bg-amber-50 text-amber-700 border-amber-200',
            'icon'  => 'fa-clock text-amber-600',
        ];
    }

    /**
     * Resolve user profile photo URL (primary: storage/app/public/foto_profil).
     */
    private function resolveProfilePhotoUrl(?string $path): ?string
    {
        if (!$path || $this->sanitizeForDisplay($path) === '') {
            return null;
        }

        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . ltrim($path, '/'));
        }

        if (File::isFile(public_path($path))) {
            return asset(ltrim($path, '/'));
        }

        return null;
    }

    /**
     * Resolve organization logo URL (primary: public/images/logos).
     */
    private function resolveLogoUrl(?string $path): ?string
    {
        if (!$path || $this->sanitizeForDisplay($path) === '') {
            return null;
        }

        if (File::isFile(public_path($path))) {
            return asset(ltrim($path, '/'));
        }

        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . ltrim($path, '/'));
        }

        return null;
    }
}
