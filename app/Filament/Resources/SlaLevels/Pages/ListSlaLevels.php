<?php

namespace App\Filament\Resources\SlaLevels\Pages;

use App\Filament\Resources\SlaLevels\SlaLevelResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSlaLevels extends ListRecords
{
    protected static string $resource = SlaLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
