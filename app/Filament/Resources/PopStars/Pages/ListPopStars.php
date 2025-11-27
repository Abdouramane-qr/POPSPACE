<?php

namespace App\Filament\Resources\PopStars\Pages;

use App\Filament\Resources\PopStars\PopStarResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPopStars extends ListRecords
{
    protected static string $resource = PopStarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
