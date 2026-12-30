<?php

namespace App\Filament\Resources\MyTickets\Tables;

use App\Filament\Actions\SuiviAction;
use App\Models\Ticket;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MyTicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Description')
                    ->limit(60)
                    ->tooltip(fn (Ticket $record): string => $record->title)
                    ->searchable(),
                TextColumn::make('client.name')
                    ->label('Service concerné')
                    ->badge(),
                TextColumn::make('slaLevel.name')
                    ->label('Priorité')
                    ->placeholder('En évaluation'),
                TextColumn::make('resolution_due_at')
                    ->label('Délai de résolution')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('En évaluation')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => [
                        'ouvert' => 'Ouvert',
                        'en_cours' => 'En cours',
                        'resolu' => 'Résolu',
                    ][$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'en_cours' => 'warning',
                        'resolu' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label('Déclaré le')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->filters([
                SelectFilter::make('client_id')
                    ->label('Service concerné')
                    ->relationship('client', 'name'),
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'ouvert' => 'Ouvert',
                        'en_cours' => 'En cours',
                        'resolu' => 'Résolu',
                    ]),
            ])
            ->recordActions([SuiviAction::make()]);
    }
}
