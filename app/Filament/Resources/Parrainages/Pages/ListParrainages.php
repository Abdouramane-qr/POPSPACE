<?php

namespace App\Filament\Resources\Parrainages\Pages;

use App\Filament\Resources\Parrainages\ParrainageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListParrainages extends ListRecords
{
    protected static string $resource = ParrainageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
