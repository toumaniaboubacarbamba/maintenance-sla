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
                    ->required(),
                TextInput::make('response_minutes')
                    ->required()
                    ->numeric(),
                TextInput::make('resolution_minutes')
                    ->required()
                    ->numeric(),
            ]);
    }
}
