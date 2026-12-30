<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class VerifierSla extends Command
{
    protected $signature = 'sla:verifier';

    protected $description = 'Alerte sur les tickets à risque ou dépassés';

    public function handle(): void
    {
        $admins = User::where('role', 'admin')->get();

        foreach (Ticket::with(['technician', 'slaLevel', 'client.responsables'])->where('status', '!=', 'resolu')->get() as $ticket) {
            $etat = $ticket->etatSla();

            if (! in_array($etat, ['À risque', 'Dépassé'], true) || $ticket->sla_alert === $etat) {
                continue;
            }

            $users = collect([$ticket->technician])->filter();
            $responsables = $ticket->client?->responsables ?? collect();

            if ($etat === 'Dépassé' || $users->isEmpty()) {
                $users = $users->merge($responsables)->merge($admins);
            }

            $recipients = $users->filter()->unique('id');

            if ($recipients->isEmpty()) {
                continue;
            }

            $titre = Str::limit($ticket->title, 80);

            $notification = Notification::make()
                ->title("SLA {$etat} : {$titre}")
                ->body("Ticket n° {$ticket->id}");

            foreach ($recipients as $user) {
                $user->notifyNow($notification->toDatabase());
            }

            $ticket->sla_alert = $etat;
            $ticket->saveQuietly();
        }
    }
}
