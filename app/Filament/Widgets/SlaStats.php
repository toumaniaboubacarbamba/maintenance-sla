<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Tickets\TicketResource;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class SlaStats extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user !== null && ! $user->isClient();
    }

    protected function getStats(): array
    {
        // Le technicien ne compte que ses tickets
        $tickets = TicketResource::getEloquentQuery()->get();

        $ouverts = $tickets->where('status', '!=', 'resolu');
        $resolus = $tickets->where('status', 'resolu');
        $respectes = $resolus->filter(fn ($t) => $t->etatSla() === 'Respecté')->count();

        $taux = $resolus->count()
            ? round($respectes * 100 / $resolus->count()).' %'
            : '—';

        return [
            Stat::make('Incidents ouverts', $ouverts->count()),
            Stat::make('À risque', $ouverts->filter(fn ($t) => $t->etatSla() === 'À risque')->count())
                ->color('warning'),
            Stat::make('Dépassés', $ouverts->filter(fn ($t) => $t->etatSla() === 'Dépassé')->count())
                ->color('danger'),
            Stat::make('Respect du SLA', $taux)
                ->description('Objectif : 90 %')
                ->color('success'),
        ];
    }
}
