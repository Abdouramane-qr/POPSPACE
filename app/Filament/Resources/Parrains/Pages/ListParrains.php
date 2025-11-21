<?php

namespace App\Filament\Resources\Parrains\Pages;

use App\Filament\Resources\Parrains\ParrainResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListParrains extends ListRecords
{
    protected static string $resource = ParrainResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
