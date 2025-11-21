<?php

namespace App\Filament\Resources\InvitationCodes\Pages;

use App\Filament\Resources\InvitationCodes\InvitationCodeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInvitationCodes extends ListRecords
{
    protected static string $resource = InvitationCodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
