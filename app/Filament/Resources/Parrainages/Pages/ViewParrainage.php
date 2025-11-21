<?php

namespace App\Filament\Resources\Parrainages\Pages;

use App\Filament\Resources\Parrainages\ParrainageResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewParrainage extends ViewRecord
{
    protected static string $resource = ParrainageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
