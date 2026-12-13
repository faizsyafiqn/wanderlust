<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Administrator;
use App\Support\MediaUrl;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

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
            $admin = Administrator::create([
                'id_user' => $user->id_user,
                'jabatan' => 'Administrator',
                'nip' => '-',
            ]);
        }

        // Ambil data session log dari tabel sessions
        $sessions = DB::table('sessions')
            ->where('user_id', $user->id_user)
            ->orderBy('last_activity', 'desc')
            ->get();

        // Map session data untuk tampilan yang rapi dan premium
        $mappedSessions = $sessions->map(function ($session) {
            $agentInfo = $this->parseAgent($session->user_agent);
            
            // Tentukan lokasi akses realistis / localhost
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
                'is_current' => $session->id === session()->getId()
            ];
        });

        return view('admin.profil', compact('user', 'admin', 'mappedSessions'));
    }

    /**
     * Perbarui data identitas administrator.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id_user . ',id_user',
            'jabatan' => 'required|string|max:255',
            'nip' => 'required|string|max:255',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Perbarui data user
        $user->name = $request->name;
        $user->email = $request->email;

        // Handle upload foto profil
        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama jika ada
            if ($user->foto_profil) {
                MediaUrl::deletePublicFile($user->foto_profil, ['uploads/profile', 'profile_photos', 'foto_profil']);
            }

            $uploadDir = public_path('uploads/profile');
            File::ensureDirectoryExists($uploadDir);

            $file = $request->file('foto_profil');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $user->foto_profil = $filename;
        }

        $user->save();

        // Perbarui data administrator
        $admin = $user->administrator;
        if (!$admin) {
            $admin = new Administrator();
            $admin->id_user = $user->id_user;
        }
        $admin->jabatan = $request->jabatan;
        $admin->nip = $request->nip;
        $admin->save();

        return redirect()->back()->with('success', 'Data identitas profil berhasil diperbarui!');
    }

    /**
     * Perbarui password administrator dengan Hash::check.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:3|confirmed',
        ], [
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password_baru.min' => 'Password baru minimal harus 3 karakter.',
        ]);

        // Verifikasi password lama untuk keamanan
        if (!Hash::check($request->password_lama, $user->password)) {
            return redirect()->back()->with('error', 'Gagal memperbarui password: Password lama salah.');
        }

        // Simpan password baru
        $user->password = Hash::make($request->password_baru);
        $user->save();

        return redirect()->back()->with('success', 'Password berhasil diperbarui!');
    }

    /**
     * Logout dari semua sesi perangkat lain.
     */
    public function logoutOtherDevices(Request $request)
    {
        $user = Auth::user();

        // Hapus semua data sesi di database milik user ini kecuali sesi yang saat ini aktif
        DB::table('sessions')
            ->where('user_id', $user->id_user)
            ->where('id', '!=', session()->getId())
            ->delete();

        return redirect()->back()->with('success', 'Berhasil keluar dari semua perangkat lain!');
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

        // Deteksi OS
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

        // Deteksi Browser
        if (preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Safari/i', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/Edge/i', $userAgent)) {
            $browser = 'Edge';
        } elseif (preg_match('/Opera/i', $userAgent)) {
            $browser = 'Opera';
        }

        return [
            'browser' => $browser,
            'os' => $os
        ];
    }
}
