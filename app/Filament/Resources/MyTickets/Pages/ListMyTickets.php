<?php

namespace App\Filament\Resources\MyTickets\Pages;

use App\Filament\Resources\MyTickets\MyTicketResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMyTickets extends ListRecords
{
    protected static string $resource = MyTicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Déclarer un incident'),
        ];
    }
}
