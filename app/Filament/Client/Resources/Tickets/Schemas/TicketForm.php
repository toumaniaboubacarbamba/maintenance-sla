<?php

namespace App\Filament\Client\Resources\Tickets\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Objet')->required()->maxLength(255),
            Textarea::make('description')->label('Décrivez votre problème')->required()->rows(5),
        ]);
    }
}
