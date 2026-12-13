<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller {

    public function showLoginForm() {
        return view('auth.login');
    }

    public function authenticate(Request $request) {
        $normalizedEmail = strtolower(trim((string) $request->input('email', '')));
        $request->merge(['email' => $normalizedEmail]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $matchedUser = User::whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();
        $attemptEmail = $matchedUser ? $matchedUser->email : $normalizedEmail;

        if (Auth::attempt(['email' => $attemptEmail, 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            $user = Auth::user();

            if (strtolower(trim((string) ($user->status ?? 'aktif'))) === 'suspended') {
                $reason = $user->alasan_pemblokiran ?: 'Melanggar aturan penggunaan aplikasi.';
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda ditangguhkan karena: ' . $reason
                ]);
            }

            $role = strtolower(trim((string) $user->role));
            switch ($role) {
                case 'admin':
                    return redirect()->route('dashboard.admin');
                case 'pemilik':
                case 'ptw':
                    return redirect()->route('dashboard.ptw');
                case 'wisatawan':
                    return redirect()->route('home');
                default:
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()->route('login')->withErrors([
                        'email' => 'Peran akun tidak valid (Role: ' . $role . ').'
                    ]);
            }
        }

        return redirect()->route('login')->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput(['email' => $normalizedEmail]);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}