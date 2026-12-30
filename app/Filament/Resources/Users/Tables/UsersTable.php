<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('email')->label('E-mail')->searchable(),
                TextColumn::make('role')
                    ->label('Rôle')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => [
                        'admin' => 'Super-admin',
                        'responsable' => 'Responsable de service',
                        'technicien' => 'Membre / Technicien',
                        'client' => 'Demandeur',
                    ][$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'danger',
                        'responsable' => 'primary',
                        'technicien' => 'warning',
                        'client' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('client.name')->label('Service')->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Rôle')
                    ->options([
                        'admin' => 'Super-admin',
                        'responsable' => 'Responsable de service',
                        'technicien' => 'Membre / Technicien',
                        'client' => 'Demandeur',
                    ]),
                SelectFilter::make('client_id')
                    ->label('Service')
                    ->relationship('client', 'name'),
            ])
            ->recordActions([EditAction::make()]);
    }
}
