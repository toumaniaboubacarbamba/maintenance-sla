<?php

namespace App\Filament\Client\Resources\Tickets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
    TextColumn::make('title')->label('Objet'),
    TextColumn::make('declarant.name')->label('Déclaré par')->placeholder('—'),
    TextColumn::make('slaLevel.name')->label('Priorité')->placeholder('En évaluation'),
    TextColumn::make('status')->label('Statut')->badge(),
    TextColumn::make('created_at')->label('Déclaré le')->dateTime('d/m/Y H:i'),
]);
            /* ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]); */
    }
}
