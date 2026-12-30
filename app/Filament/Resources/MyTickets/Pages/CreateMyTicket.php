<?php

namespace App\Filament\Resources\MyTickets\Pages;

use App\Filament\Resources\MyTickets\MyTicketResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMyTicket extends CreateRecord
{
    protected static string $resource = MyTicketResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
