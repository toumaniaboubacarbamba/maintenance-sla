<?php

namespace App\Providers;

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
        \Illuminate\Notifications\DatabaseNotification::created(function ($notification) {
    defer(function () use ($notification) {
        $user = $notification->notifiable;
        $titre = $notification->data['title'] ?? 'Notification';
        $texte = $notification->data['body'] ?? '';
        $lien = url($user->role === 'client' ? '/client' : '/admin');

        rescue(fn () => \Illuminate\Support\Facades\Mail::raw(
            "Bonjour {$user->name},\n\n{$titre}\n{$texte}\n\n{$lien}",
            fn ($message) => $message->to($user->email)->subject($titre)
        ));
    });
});
    }
}
