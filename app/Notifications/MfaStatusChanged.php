<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Tells the account owner whenever two-factor authentication is turned on or off,
 * so an attacker who enrolls their own authenticator cannot do it silently.
 */
class MfaStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public bool $enabled, public string $ip)
    {
        $this->afterCommit();
    }

    /** @return array<int, int> */
    public function backoff(): array
    {
        return [10, 30, 60];
    }

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $state = $this->enabled ? 'diaktifkan' : 'dinonaktifkan';

        return (new MailMessage)
            ->subject('Autentikasi dua faktor '.$state)
            ->line('Autentikasi dua faktor pada akun '.config('app.name').' Anda baru saja '.$state.'.')
            ->line('Waktu: '.now()->timezone('Asia/Jakarta')->format('d M Y H:i').' WIB. Alamat IP: '.$this->ip.'.')
            ->line('Jika bukan Anda yang melakukannya, segera hubungi admin LPPM agar akun dikunci dan MFA diatur ulang.');
    }
}
