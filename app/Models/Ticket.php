<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $guarded = [];

    protected $casts = [
        'response_due_at' => 'datetime',
        'resolution_due_at' => 'datetime',
        'responded_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function client() { return $this->belongsTo(Client::class); }
    public function slaLevel() { return $this->belongsTo(SlaLevel::class); }
    public function technician() { return $this->belongsTo(User::class, 'technician_id'); }

    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket) {
            $start = now();
            $sla = $ticket->slaLevel;

            $ticket->response_due_at = \App\Services\SlaCalculator::addMinutes($start, $sla->response_minutes);
            $ticket->resolution_due_at = \App\Services\SlaCalculator::addMinutes($start, $sla->resolution_minutes);
            $ticket->created_by = \Illuminate\Support\Facades\Auth::id();
        });

        static::updating(function (Ticket $ticket) {
            if ($ticket->isDirty('sla_level_id')) {
                $sla = SlaLevel::find($ticket->sla_level_id);
                $ticket->response_due_at = \App\Services\SlaCalculator::addMinutes($ticket->created_at, $sla->response_minutes);
                $ticket->resolution_due_at = \App\Services\SlaCalculator::addMinutes($ticket->created_at, $sla->resolution_minutes);
                $ticket->sla_alert = null;
            }
        });

        static::created(function (Ticket $ticket) {
            $notification = \Filament\Notifications\Notification::make()
                ->title("Nouvel incident : {$ticket->title}");

            foreach (User::where('role', 'admin')->get() as $admin) {
                $admin->notifyNow($notification->toDatabase());
            }
        });

        static::updated(function (Ticket $ticket) {
    if (! $ticket->wasChanged('status')) {
        return;
    }

    $statut = ['ouvert' => 'Ouvert', 'en_cours' => 'En cours', 'resolu' => 'Résolu'][$ticket->status] ?? $ticket->status;

    $notification = \Filament\Notifications\Notification::make()
        ->title("Incident « {$ticket->title} » : {$statut}");

    $comptes = User::where('role', 'client')->where('client_id', $ticket->client_id)->get();

    foreach ($comptes as $compte) {
        $compte->notifyNow($notification->toDatabase());
    }
});
    }

    public function etatSla(): string
    {
        // Heure de l'action si elle a eu lieu, sinon maintenant
        $reponse = $this->responded_at ?? now();
        $resolution = $this->resolved_at ?? now();

        if (($this->response_due_at && $this->response_due_at < $reponse)
            || ($this->resolution_due_at && $this->resolution_due_at < $resolution)) {
            return 'Dépassé';
        }

        if ($this->resolved_at) {
            return 'Respecté';
        }

        $prochaine = $this->responded_at ? $this->resolution_due_at : $this->response_due_at;

        if ($prochaine && \App\Services\SlaCalculator::addMinutes(now(), 60) >= $prochaine) {
            return 'À risque';
        }

        return 'En cours';
    }

    public function declarant() { return $this->belongsTo(User::class, 'created_by'); }
}
