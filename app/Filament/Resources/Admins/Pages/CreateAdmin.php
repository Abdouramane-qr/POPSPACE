<?php

namespace App\Filament\Resources\Admins\Pages;

use App\Filament\Resources\Admins\AdminResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAdmin extends CreateRecord
{
    protected static string $resource = AdminResource::class;

    /**
     * Force statut actif + email vérifié + rôle admin.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['status'] = 'active';
        $data['email_verified'] = true;
        $data['profile_completed'] = true;

        return $data;
    }

    protected function afterCreate(): void
    {
        // S'assurer que le rôle admin est présent
        $this->record->roles()->firstOrCreate(['role' => 'admin']);
    }
}
