<?php

namespace App\Filament\Resources\Parrains\Pages;

use App\Filament\Resources\Parrains\ParrainResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;

class EditParrain extends EditRecord
{
    protected static string $resource = ParrainResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Hash password if it was provided
        if (isset($data['password']) && filled($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            // Remove password from data if not provided (keep existing)
            unset($data['password']);
        }

        return $data;
    }
}
