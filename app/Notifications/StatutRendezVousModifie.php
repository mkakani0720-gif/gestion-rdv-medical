<?php

namespace App\Notifications;

use App\Models\RendezVous;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StatutRendezVousModifie extends Notification
{
    public function __construct(private RendezVous $rendezVous)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $libelles = ['accepte' => 'accepté', 'refuse' => 'refusé', 'annule' => 'annulé'];
        $etat = $libelles[$this->rendezVous->statut] ?? $this->rendezVous->statut;
        $debut = $this->rendezVous->debut();

        return (new MailMessage)
            ->subject('Votre rendez-vous a été ' . $etat)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Votre rendez-vous du ' . $debut->format('d/m/Y') . ' à ' . $debut->format('H:i') . ' avec Dr. ' . $this->rendezVous->medecin->user->name . ' a été ' . $etat . '.')
            ->action('Voir mes rendez-vous', route('rendez-vous.index'))
            ->salutation('Plateforme médicale');
    }
}
