<?php

namespace App\Filament\Client\Resources\Tickets\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('title')->label('Objet')->required()->maxLength(255),
                Textarea::make('description')->required()->rows(5),
                Select::make('sla_level_id')
                    ->label('Priorité')
                    ->relationship('slaLevel', 'name')
                    ->helperText('P1 : service arrêté. P2 : fonction bloquée. P3 : gêne mineure.')
                    ->required(),
            ]);
    }
}
