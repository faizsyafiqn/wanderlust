<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Log;

class ResetPasswordNotification extends ResetPassword
{
    /**
     * Build the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        if (static::$toMailCallback) {
            return call_user_func(static::$toMailCallback, $notifiable, $this->token);
        }

        $url = $this->resetUrl($notifiable);

        if (config('mail.default') === 'log') {
            Log::info(sprintf(
                '[Wanderlust Password Reset] Email: %s | Reset URL: %s',
                $notifiable->getEmailForPasswordReset(),
                $url
            ));
        }

        return $this->buildWanderlustMailMessage($notifiable, $url);
    }

    /**
     * Build the Wanderlust-branded reset password mail message.
     *
     * @param  mixed  $notifiable
     * @param  string  $url
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    protected function buildWanderlustMailMessage($notifiable, string $url): MailMessage
    {
        $expireMinutes = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);
        $name = $notifiable->name ?? 'Pengguna Wanderlust';

        return (new MailMessage)
            ->subject('Reset Password Akun Wanderlust')
            ->greeting("Halo, {$name}!")
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun Wanderlust Anda.')
            ->action('Reset Password', $url)
            ->line("Tautan reset password ini berlaku selama {$expireMinutes} menit.")
            ->line('Jika Anda tidak merasa mengajukan permintaan ini, abaikan email ini dan kata sandi Anda tidak akan berubah.')
            ->salutation('Salam hangat, Tim Wanderlust');
    }
}
