<?php

namespace App\Filament\Resources\InvitationCodes\Pages;

use App\Filament\Resources\InvitationCodes\InvitationCodeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditInvitationCode extends EditRecord
{
    protected static string $resource = InvitationCodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
