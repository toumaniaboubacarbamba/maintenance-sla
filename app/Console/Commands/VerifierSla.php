<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;

class VerifierSla extends Command
{
    protected $signature = 'sla:verifier';
    protected $description = 'Alerte sur les tickets à risque ou dépassés';

    public function handle(): void
    {
        foreach (Ticket::where('status', '!=', 'resolu')->get() as $ticket) {
            $etat = $ticket->etatSla();

            if (! in_array($etat, ['À risque', 'Dépassé']) || $ticket->sla_alert === $etat) {
                continue;
            }

            $users = collect([$ticket->technician]);

            if ($etat === 'Dépassé') {
                $users = $users->merge(User::where('role', 'admin')->get());
            }

            $notification = Notification::make()
                ->title("SLA $etat : {$ticket->title}")
                ->body("Ticket n° {$ticket->id}");

            foreach ($users->filter()->unique('id') as $user) {
                $user->notifyNow($notification->toDatabase());
            }

            $ticket->sla_alert = $etat;
            $ticket->saveQuietly();
        }
    }
}
