<?php

namespace App\Providers;

use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Mail;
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
        DatabaseNotification::created(function ($notification) {
            defer(function () use ($notification) {
                $user = $notification->notifiable;
                $titre = $notification->data['title'] ?? 'Notification';
                $texte = $notification->data['body'] ?? '';
                $lien = url('/admin');

                rescue(fn () => Mail::raw(
                    "Bonjour {$user->name},\n\n{$titre}\n{$texte}\n\n{$lien}",
                    fn ($message) => $message->to($user->email)->subject($titre)
                ));
            });
        });
    }
}
