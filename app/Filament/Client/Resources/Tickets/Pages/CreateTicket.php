<?php

namespace App\Filament\Client\Resources\Tickets\Pages;

use App\Filament\Client\Resources\Tickets\TicketResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTicket extends CreateRecord
{
    protected static string $resource = TicketResource::class;
}
