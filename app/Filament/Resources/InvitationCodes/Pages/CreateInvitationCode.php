<?php

namespace App\Filament\Resources\InvitationCodes\Pages;

use App\Filament\Resources\InvitationCodes\InvitationCodeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInvitationCode extends CreateRecord
{
    protected static string $resource = InvitationCodeResource::class;
}
