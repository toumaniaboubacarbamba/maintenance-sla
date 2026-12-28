<?php

namespace App\Filament\Client\Resources\Tickets\Tables;

use App\Filament\Actions\SuiviAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Objet')->searchable(),
                TextColumn::make('slaLevel.name')->label('Priorité')->placeholder('En évaluation'),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ['ouvert' => 'Ouvert', 'en_cours' => 'En cours', 'resolu' => 'Résolu'][$state] ?? $state),
                TextColumn::make('declarant.name')->label('Déclaré par')->placeholder('—'),
                TextColumn::make('created_at')->label('Déclaré le')->dateTime('d/m/Y H:i'),
            ])
            ->recordActions([SuiviAction::make()]);
    }
}
