<?php

namespace App\Observers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class TicketObserver
{
    public function created(Ticket $ticket): void
    {
        $this->noter($ticket, 'Incident déclaré');
    }

    public function updated(Ticket $ticket): void
    {
        if ($ticket->wasChanged('sla_level_id')) {
            $this->noter($ticket, 'Priorité : ' . ($ticket->slaLevel()->first()?->name ?? 'à évaluer'));
        }

        if ($ticket->wasChanged('technician_id')) {
            $this->noter($ticket, 'Technicien : ' . ($ticket->technician()->first()?->name ?? 'non affecté'));
        }

        if ($ticket->wasChanged('status')) {
            $statuts = ['ouvert' => 'Ouvert', 'en_cours' => 'En cours', 'resolu' => 'Résolu'];
            $this->noter($ticket, 'Statut : ' . ($statuts[$ticket->status] ?? $ticket->status));
        }
    }

    private function noter(Ticket $ticket, string $texte): void
    {
        $ticket->comments()->create([
            'user_id' => Auth::id(),
            'body' => $texte,
            'automatic' => true,
        ]);
    }
}
