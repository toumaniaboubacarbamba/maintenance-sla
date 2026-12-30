<?php

namespace App\Filament\Resources\SlaLevels\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SlaLevelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom')
                    ->required(),
                TextInput::make('response_minutes')
                    ->label('Délai de prise en charge (minutes ouvrées)')
                    ->required()
                    ->numeric()
                    ->minValue(1),
                TextInput::make('resolution_minutes')
                    ->label('Délai de résolution (minutes ouvrées)')
                    ->required()
                    ->numeric()
                    ->minValue(1),
            ]);
    }
}
