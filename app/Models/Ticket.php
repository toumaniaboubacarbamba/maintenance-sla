<?php

namespace App\Models;

use App\Observers\TicketObserver;
use App\Services\SlaCalculator;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

#[ObservedBy(TicketObserver::class)]
class Ticket extends Model
{
    protected $guarded = [];

    protected $casts = [
        'response_due_at' => 'datetime',
        'resolution_due_at' => 'datetime',
        'responded_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function slaLevel()
    {
        return $this->belongsTo(SlaLevel::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function declarant()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    protected static function booted(): void
    {
        // Avant la création : auteur et échéances
        static::creating(function (Ticket $ticket) {
            $ticket->created_by = Auth::id();

            if ($sla = $ticket->slaLevel) {
                $ticket->response_due_at = SlaCalculator::addMinutes(now(), $sla->response_minutes);
                $ticket->resolution_due_at = SlaCalculator::addMinutes(now(), $sla->resolution_minutes);
            }
        });

        // Avant la modification : priorité et dates de traitement
        static::updating(function (Ticket $ticket) {
            if ($ticket->isDirty('sla_level_id') && $ticket->sla_level_id) {
                if ($sla = SlaLevel::find($ticket->sla_level_id)) {
                    $ticket->response_due_at = SlaCalculator::addMinutes($ticket->created_at, $sla->response_minutes);
                    $ticket->resolution_due_at = SlaCalculator::addMinutes($ticket->created_at, $sla->resolution_minutes);
                    $ticket->sla_alert = null;
                }
            }

            if ($ticket->status !== 'ouvert') {
                $ticket->responded_at ??= now();
            }

            if ($ticket->status === 'resolu') {
                $ticket->resolved_at ??= now();
            } elseif ($ticket->isDirty('status')) {
                $ticket->resolved_at = null;
            }
        });

        // Après la création : prévenir les responsables du service concerné et les super-admins
        static::created(function (Ticket $ticket) {
            $service = $ticket->client()->first()?->name;
            $titre = Str::limit($ticket->title, 80);

            $responsables = User::where('role', 'responsable')
                ->where('client_id', $ticket->client_id)
                ->get();

            $admins = User::where('role', 'admin')->get();

            $destinataires = $responsables
                ->merge($admins)
                ->unique('id')
                ->reject(fn (User $user): bool => $user->id === Auth::id());

            $notification = Notification::make()
                ->title($service ? "Nouvel incident ({$service}) : {$titre}" : "Nouvel incident : {$titre}")
                ->body($ticket->declarant ? "Déclaré par {$ticket->declarant->name}" : null);

            foreach ($destinataires as $user) {
                $user->notifyNow($notification->toDatabase());
            }
        });

        // Après la modification : prévenir la personne assignée, le déclarant et les responsables
        static::updated(function (Ticket $ticket) {
            $titre = Str::limit($ticket->title, 80);

            if ($ticket->wasChanged('technician_id') && $ticket->technician) {
                $ticket->technician->notifyNow(
                    Notification::make()
                        ->title("Incident assigné : {$titre}")
                        ->body($ticket->response_due_at
                            ? "À prendre en charge avant le {$ticket->response_due_at->format('d/m/Y H:i')}"
                            : 'Priorité à évaluer')
                        ->toDatabase()
                );
            }

            if ($ticket->wasChanged('status')) {
                $statut = ['ouvert' => 'Ouvert', 'en_cours' => 'En cours', 'resolu' => 'Résolu'][$ticket->status] ?? $ticket->status;
                $notification = Notification::make()->title("Incident « {$titre} » : {$statut}");

                $destinataires = User::where('role', 'responsable')
                    ->where('client_id', $ticket->client_id)
                    ->get()
                    ->push($ticket->declarant)
                    ->filter()
                    ->unique('id')
                    ->reject(fn (User $user): bool => $user->id === Auth::id());

                foreach ($destinataires as $compte) {
                    $compte->notifyNow($notification->toDatabase());
                }
            }
        });
    }

    public function etatSla(): string
    {
        if (! $this->sla_level_id) {
            return 'À qualifier';
        }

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

        if ($prochaine && SlaCalculator::addMinutes(now(), 60) >= $prochaine) {
            return 'À risque';
        }

        return 'En cours';
    }
}
