<?php

namespace App\Filament\Client\Resources\Tickets\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('client_id')
                ->label('Service concerné')
                ->relationship('client', 'name')
                ->searchable()
                ->preload()
                ->required(),
            Textarea::make('title')
                ->label('Description')
                ->required()
                ->rows(5)
                ->maxLength(2000)
                ->columnSpanFull(),
            FileUpload::make('attachment')
                ->label('Capture d’écran (facultatif, 2 Mo maximum)')
                ->disk('local')
                ->directory('pieces-jointes')
                ->visibility('private')
                ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                ->maxSize(2048)
                ->columnSpanFull(),
        ]);
    }
}
