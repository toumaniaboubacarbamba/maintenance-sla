<?php

namespace App\Filament\Resources\Tickets\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;



class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('client_id')
                    ->label('Client')
                    ->relationship('client', 'name')
                    ->disabled(fn () => self::estTechnicien())
                    ->required(),

                Select::make('sla_level_id')
                    ->label('Niveau SLA')
                    ->relationship('slaLevel', 'name')
                    ->disabled(fn () => self::estTechnicien())
                    ->required(),

                Select::make('technician_id')
                    ->label('Technicien')
                    ->relationship('technician', 'name', fn ($query) => $query->where('role', 'technicien'))
                    ->searchable()
                    ->preload()
                    ->disabled(fn () => self::estTechnicien()),

                TextInput::make('title')
                    ->disabled(fn () => self::estTechnicien())
                    ->required(),

                Textarea::make('description')
                    ->disabled(fn () => self::estTechnicien())
                    ->columnSpanFull(),

                Select::make('status')
                    ->options([
                        'ouvert' => 'Ouvert',
                        'en_cours' => 'En cours',
                        'resolu' => 'Résolu',
                    ])
                    ->default('ouvert')
                    ->required(),

                DateTimePicker::make('response_due_at')
                    ->disabled(),

                DateTimePicker::make('resolution_due_at')
                    ->disabled(),

                DateTimePicker::make('responded_at')
                    ->disabled(),

                DateTimePicker::make('resolved_at')
                    ->disabled(),
            ]);
    }

    protected static function estTechnicien(): bool
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return ! $user->isAdmin();
    }
}
