<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    /**
     * Display the form to request a password reset link.
     */
    public function showLinkRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send a password reset link to the given user.
     */
    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if ($user && $user->status === 'suspended') {
            $reason = $user->alasan_pemblokiran ?: 'Melanggar aturan penggunaan aplikasi.';

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Akun Anda ditangguhkan sehingga tidak dapat melakukan reset password. Alasan: ' . $reason,
                ]);
        }

        $status = Password::sendResetLink(['email' => $validated['email']]);

        if ($status === Password::RESET_LINK_SENT) {
            $redirect = back()->with(
                'status',
                'Tautan reset password telah dikirim ke alamat email Anda. Silakan periksa kotak masuk Anda.'
            );

            if (config('mail.default') === 'log') {
                $redirect->with(
                    'mail_log_hint',
                    'Mode pengembangan aktif (MAIL_MAILER=log): email dan tautan reset password dicatat di file storage/logs/laravel.log.'
                );
            }

            return $redirect;
        }

        $errorMessage = match ($status) {
            Password::INVALID_USER => 'Kami tidak dapat menemukan akun dengan alamat email tersebut.',
            Password::RESET_THROTTLED => 'Tautan reset password baru saja dikirim. Harap tunggu beberapa saat sebelum mencoba lagi.',
            default => __($status),
        };

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $errorMessage]);
    }

    /**
     * Display the password reset view for the given token.
     */
    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    /**
     * Reset the given user's password.
     */
    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'token.required' => 'Token reset password tidak ditemukan.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && $user->status === 'suspended') {
            Password::deleteToken($user);
            $reason = $user->alasan_pemblokiran ?: 'Melanggar aturan penggunaan aplikasi.';

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Akun Anda ditangguhkan sehingga tidak dapat melakukan reset password. Alasan: ' . $reason,
                ]);
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Password Anda berhasil diperbarui. Silakan masuk menggunakan password baru.');
        }

        $errorMessage = match ($status) {
            Password::INVALID_TOKEN => 'Token reset password tidak valid atau sudah kedaluwarsa. Silakan ajukan permintaan reset password baru.',
            Password::INVALID_USER => 'Kami tidak dapat menemukan akun dengan alamat email tersebut.',
            default => __($status),
        };

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $errorMessage]);
    }
}
