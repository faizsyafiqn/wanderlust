<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wisatawan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            $googleEmail = strtolower(trim((string) $googleUser->getEmail()));

            // Find existing user by google_id or email (case-insensitive)
            $user = User::where('google_id', $googleUser->getId())
                        ->orWhereRaw('LOWER(email) = ?', [$googleEmail])
                        ->first();

            if ($user) {
                // If user exists but google_id is not set, set it.
                if (empty($user->google_id)) {
                    $user->update([
                        'google_id' => $googleUser->getId(),
                    ]);
                }
            } else {
                // Register new user with Google details and assign default role 'wisatawan'
                DB::beginTransaction();
                
                $user = User::create([
                    'name' => $googleUser->getName() ?? $googleUser->getNickname() ?? 'Google User',
                    'email' => $googleEmail,
                    'google_id' => $googleUser->getId(),
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'wisatawan',
                ]);

                Wisatawan::create([
                    'id_user' => $user->id_user,
                    'status_akun' => 'aktif',
                ]);

                DB::commit();
            }

            Auth::login($user);
            session()->regenerate();

            if (strtolower(trim((string) ($user->status ?? 'aktif'))) === 'suspended') {
                $reason = $user->alasan_pemblokiran ?: 'Melanggar aturan penggunaan aplikasi.';
                Auth::logout();
                session()->invalidate();
                session()->regenerateToken();
                
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda ditangguhkan karena: ' . $reason
                ]);
            }

            // Redirect based on role
            $role = strtolower(trim((string) $user->role));
            switch ($role) {
                case 'admin':
                    return redirect()->route('dashboard.admin');
                case 'pemilik':
                case 'ptw':
                    return redirect()->route('dashboard.ptw');
                case 'wisatawan':
                default:
                    return redirect()->route('home');
            }

        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal login menggunakan Google: ' . $e->getMessage(),
            ]);
        }
    }
}
