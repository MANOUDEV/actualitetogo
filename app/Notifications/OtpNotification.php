<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OtpNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected string $code,
        protected string $purpose,
        protected int $expiresInMinutes
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $operation = match ($this->purpose) {
            'login' => 'connexion à votre compte',
            'registration' => 'création de votre compte',
            'password_reset' => 'réinitialisation de votre mot de passe',
            default => 'vérification de votre adresse email',
        };

        return (new MailMessage)
            ->subject('Votre code de vérification - Togo Actualité')
            ->greeting('Bonjour,')
            ->line('Une demande de ' . $operation . ' a été effectuée avec votre adresse email.')
            ->line('Pour continuer, veuillez utiliser le code de vérification suivant :')
            ->line('**' . $this->code . '**')
            ->line('Ce code est valable pendant ' . $this->expiresInMinutes . ' minutes.')
            ->line('Ce code est personnel et confidentiel. Ne le communiquez à personne, même à une personne prétendant appartenir à notre équipe.')
            ->line('Si vous n’êtes pas à l’origine de cette demande, ignorez simplement cet email. Aucune action supplémentaire n’est nécessaire.')
            ->salutation('L’équipe Togo Actualité');
    }
}
