<?php

namespace App\Filament\Resources\PopStars\Pages;

use App\Filament\Resources\PopStars\PopStarResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPopStar extends EditRecord
{
    protected static string $resource = PopStarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
