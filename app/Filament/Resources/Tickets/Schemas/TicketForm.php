<?php

namespace App\Filament\Resources\Tickets\Schemas;

use App\Models\Ticket;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('client_id')
                    ->label('Service')
                    ->relationship('client', 'name')
                    ->default(fn (): ?int => Auth::user()?->isResponsable() ? Auth::user()->client_id : null)
                    ->disabled(fn (): bool => ! (Auth::user()?->isAdmin() ?? false))
                    ->dehydrated()
                    ->required(),

                Select::make('sla_level_id')
                    ->label('Niveau SLA')
                    ->relationship('slaLevel', 'name')
                    ->disabled(fn (): bool => self::estTechnicien())
                    ->required(),

                Select::make('technician_id')
                    ->label('Assigné à')
                    ->relationship('technician', 'name', function (Builder $query): Builder {
                        /** @var User|null $user */
                        $user = Auth::user();

                        if ($user?->isResponsable()) {
                            return $query
                                ->whereIn('role', ['responsable', 'technicien'])
                                ->where('client_id', $user->client_id);
                        }

                        return $query->whereIn('role', ['admin', 'responsable', 'technicien']);
                    })
                    ->searchable()
                    ->preload()
                    ->disabled(fn (): bool => self::estTechnicien()),

                Textarea::make('title')
                    ->label('Description')
                    ->rows(4)
                    ->maxLength(2000)
                    ->disabled(fn (): bool => self::estTechnicien())
                    ->columnSpanFull()
                    ->required(),

                Textarea::make('description')
                    ->label('Détails historiques')
                    ->visible(fn (?Ticket $record): bool => filled($record?->description))
                    ->disabled()
                    ->columnSpanFull(),

                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'ouvert' => 'Ouvert',
                        'en_cours' => 'En cours',
                        'resolu' => 'Résolu',
                    ])
                    ->default('ouvert')
                    ->required(),

                DateTimePicker::make('response_due_at')
                    ->label('Prise en charge avant')
                    ->seconds(false)
                    ->disabled(),

                DateTimePicker::make('resolution_due_at')
                    ->label('Résolution avant')
                    ->seconds(false)
                    ->disabled(),

                DateTimePicker::make('responded_at')
                    ->label('Pris en charge le')
                    ->seconds(false)
                    ->disabled(),

                DateTimePicker::make('resolved_at')
                    ->label('Résolu le')
                    ->seconds(false)
                    ->disabled(),
            ]);
    }

    protected static function estTechnicien(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user?->isTechnicien() ?? true;
    }
}
