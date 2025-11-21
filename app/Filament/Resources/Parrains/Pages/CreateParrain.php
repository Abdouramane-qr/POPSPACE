<?php

namespace App\Filament\Resources\Parrains\Pages;

use App\Events\ParrainCreated;
use App\Filament\Resources\Parrains\ParrainResource;
use App\Models\UserRole;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class CreateParrain extends CreateRecord
{
    protected static string $resource = ParrainResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Store temporary password before hashing
        $this->temporaryPassword = $data['password'] ?? null;

        // Hash the password
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $data;
    }

    protected ?string $temporaryPassword = null;

    protected function afterCreate(): void
    {
        $parrain = $this->record;

        // Assign parrain role
        UserRole::create([
            'user_id' => $parrain->id,
            'role' => 'parrain',
        ]);

        // Trigger event to generate master code and send welcome email
        event(new ParrainCreated($parrain, $this->temporaryPassword));

        // Show success notification
        Notification::make()
            ->success()
            ->title('POP PARRAIN créé avec succès')
            ->body("Le code POPP a été généré et envoyé par email à {$parrain->email}")
            ->send();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return null; // We're using custom notification in afterCreate()
    }
}
