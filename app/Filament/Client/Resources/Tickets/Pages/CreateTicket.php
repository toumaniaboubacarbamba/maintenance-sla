<?php

namespace App\Filament\Client\Resources\Tickets\Pages;

use App\Filament\Client\Resources\Tickets\TicketResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTicket extends CreateRecord
{
    protected static string $resource = TicketResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
{
    $data['client_id'] = \Illuminate\Support\Facades\Auth::user()->client_id;

    return $data;
}
}


