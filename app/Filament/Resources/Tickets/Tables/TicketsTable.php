<?php

namespace App\Filament\Resources\Tickets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('etat_sla')
                    ->label('SLA')
                    ->state(fn(\App\Models\Ticket $record) => $record->etatSla())
                    ->badge()
                    ->color(fn(string $state) => match ($state) {
                        'Dépassé' => 'danger',
                        'À risque' => 'warning',
                        'Respecté' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('client_id')
                    ->numeric()
                    ->sortable(),
                    TextColumn::make('declarant.name')->label('Déclaré par')->placeholder('—'),
                TextColumn::make('sla_level_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('technician_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('status')
                    ->searchable(),
                TextColumn::make('response_due_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('resolution_due_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('responded_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('resolved_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
