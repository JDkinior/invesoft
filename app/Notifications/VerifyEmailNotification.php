<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class VerifyEmailNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $token = hash('sha256', $notifiable->email . $notifiable->id . config('app.key'));

        $verificationUrl = URL::temporarySignedRoute(
            'email.verify',
            now()->addMinutes(60),
            [
                'email' => $notifiable->email,
                'token' => $token,
            ]
        );

        return (new MailMessage)
            ->subject('Verifica tu correo - Invesoft')
            ->greeting('¡Hola ' . $notifiable->name . '!')
            ->line('Gracias por registrarte en Invesoft.')
            ->line('Por favor, haz clic en el botón de abajo para verificar tu dirección de correo electrónico.')
            ->action('Verificar correo', $verificationUrl)
            ->line('O copia este enlace en tu navegador:')
            ->line($verificationUrl)
            ->line('Este enlace expirará en 60 minutos.')
            ->line('Si no registraste esta cuenta, puedes ignorar este correo.')
            ->salutation('Saludos,')
            ->markdown('emails.layout');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
