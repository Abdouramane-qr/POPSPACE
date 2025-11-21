<?php

namespace App\Filament\Resources\Parrainages\Pages;

use App\Filament\Resources\Parrainages\ParrainageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditParrainage extends EditRecord
{
    protected static string $resource = ParrainageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
