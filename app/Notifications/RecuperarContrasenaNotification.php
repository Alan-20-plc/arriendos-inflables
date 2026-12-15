<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RecuperarContrasenaNotification extends Notification
{
    use Queueable;

    public function __construct(public string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Recuperación de acceso · Gestión de Arriendos')
            ->greeting('Hola ' . $notifiable->name . ',')
            ->line('Recibimos una solicitud para restablecer tu contraseña o tu cuenta fue bloqueada por seguridad tras 3 intentos fallidos.')
            ->action('Restablecer contraseña y desbloquear', $url)
            ->line('Este enlace expirará en 60 minutos.')
            ->line('Al cambiar tu contraseña, tu cuenta quedará desbloqueada automáticamente.');
    }
}
