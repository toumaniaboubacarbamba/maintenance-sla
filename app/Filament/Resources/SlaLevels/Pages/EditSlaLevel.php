<?php

namespace App\Filament\Resources\SlaLevels\Pages;

use App\Filament\Resources\SlaLevels\SlaLevelResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSlaLevel extends EditRecord
{
    protected static string $resource = SlaLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
