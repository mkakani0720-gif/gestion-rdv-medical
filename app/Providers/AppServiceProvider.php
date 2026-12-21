<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Email de réinitialisation en français
        ResetPassword::toMailUsing(function ($notifiable, string $token) {
            return (new MailMessage)
                ->subject('Réinitialisation de votre mot de passe')
                ->greeting('Bonjour ' . $notifiable->name . ',')
                ->line('Vous avez demandé un nouveau mot de passe.')
                ->action('Choisir un nouveau mot de passe', route('password.reset', [
                    'token' => $token,
                    'email' => $notifiable->getEmailForPasswordReset(),
                ]))
                ->line('Ce lien expire après 60 minutes. Si vous n’êtes pas à l’origine de la demande, ignorez cet email.')
                ->salutation('Plateforme médicale');
        });
    }
}
