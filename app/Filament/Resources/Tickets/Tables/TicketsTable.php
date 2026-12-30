<?php

namespace App\Filament\Resources\Tickets\Tables;

use App\Filament\Actions\SuiviAction;
use App\Models\Ticket;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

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
                TextColumn::make('title')
                    ->label('Description')
                    ->limit(60)
                    ->tooltip(fn (Ticket $record): string => $record->title)
                    ->searchable(),
                TextColumn::make('client.name')->label('Service'),
                TextColumn::make('declarant.name')->label('Déclaré par')->placeholder('—'),
                TextColumn::make('slaLevel.name')->label('Priorité')->placeholder('À évaluer'),
                TextColumn::make('technician.name')->label('Assigné à')->placeholder('Non assigné'),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ['ouvert' => 'Ouvert', 'en_cours' => 'En cours', 'resolu' => 'Résolu'][$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'en_cours' => 'warning',
                        'resolu' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('resolution_due_at')
                    ->label('Résolution avant')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'ouvert' => 'Ouvert',
                        'en_cours' => 'En cours',
                        'resolu' => 'Résolu',
                    ]),
                SelectFilter::make('sla_level_id')
                    ->label('Priorité')
                    ->relationship('slaLevel', 'name'),
                Filter::make('a_qualifier')
                    ->label('À qualifier')
                    ->query(fn (Builder $query): Builder => $query->whereNull('sla_level_id')),
                SelectFilter::make('client_id')
                    ->label('Service')
                    ->relationship('client', 'name')
                    ->visible(fn (): bool => Auth::user()?->isAdmin() ?? false),
                SelectFilter::make('technician_id')
                    ->label('Assigné à')
                    ->relationship('technician', 'name', function (Builder $query): Builder {
                        $user = Auth::user();

                        if ($user?->isResponsable()) {
                            return $query
                                ->whereIn('role', ['responsable', 'technicien'])
                                ->where('client_id', $user->client_id);
                        }

                        return $query->whereIn('role', ['admin', 'responsable', 'technicien']);
                    })
                    ->visible(fn (): bool => (Auth::user()?->isAdmin() ?? false) || (Auth::user()?->isResponsable() ?? false)),
            ])
            ->recordActions([SuiviAction::make(), EditAction::make()]);
    }
}
