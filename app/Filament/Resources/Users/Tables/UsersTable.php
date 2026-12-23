<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;


class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
    ->columns([
        TextColumn::make('name')->label('Nom')->searchable(),
        TextColumn::make('email')->searchable(),
        TextColumn::make('role')->label('Rôle')->badge(),
        TextColumn::make('client.name')->label('Entreprise'),
    ])
    ->recordActions([EditAction::make()]);
}
}
