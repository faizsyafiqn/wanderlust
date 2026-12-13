<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class LoginController extends Controller {

    public function showLoginForm() {
        return view('auth.login');
    }

    public function authenticate(Request $request) {

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->status === 'suspended') {
                $reason = $user->alasan_pemblokiran ?? 'Melanggar aturan penggunaan aplikasi.';
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda ditangguhkan karena: ' . $reason
                ]);
            }

            $role = strtolower($user->role);
            switch ($role) {
                case 'admin':
                    return redirect()->route('dashboard.admin');
                case 'pemilik':
                    return redirect()->route('dashboard.ptw');
                case 'wisatawan':
                    return redirect()->route('home');
                default:
                    Auth::logout();
                    return redirect()->route('login')->withErrors(['email' => 'Peran akun tidak valid (Role: ' . $role . ').']);
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}