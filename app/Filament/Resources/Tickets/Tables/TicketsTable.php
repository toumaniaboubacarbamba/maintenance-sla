<?php

namespace App\Filament\Resources\Tickets\Tables;

use App\Filament\Actions\SuiviAction;
use App\Models\Ticket;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('etat_sla')
                    ->label('SLA')
                    ->state(fn (Ticket $record) => $record->etatSla())
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'À qualifier' => 'info',
                        'Dépassé' => 'danger',
                        'À risque' => 'warning',
                        'Respecté' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('title')->label('Objet')->searchable(),
                TextColumn::make('client.name')->label('Service'),
                TextColumn::make('declarant.name')->label('Déclaré par')->placeholder('—'),
                TextColumn::make('slaLevel.name')->label('Priorité')->placeholder('À évaluer'),
                TextColumn::make('technician.name')->label('Technicien')->placeholder('Non affecté'),
                TextColumn::make('status')
                    ->label('Statut')
                    ->formatStateUsing(fn (string $state) => ['ouvert' => 'Ouvert', 'en_cours' => 'En cours', 'resolu' => 'Résolu'][$state] ?? $state),
                TextColumn::make('resolution_due_at')
                    ->label('Résolution avant')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—')
                    ->sortable(),
            ])
            ->recordActions([SuiviAction::make(), EditAction::make()]);
    }
}
