<?php

namespace App\Filament\Resources\InvitationCodes\Pages;

use App\Filament\Resources\InvitationCodes\InvitationCodeResource;
use App\Models\InvitationCode;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Str;
use Filament\Forms;
use Illuminate\Database\Eloquent\Builder;
use Filament\Notifications\Notification;

class ListInvitationCodes extends ListRecords
{
    protected static string $resource = InvitationCodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('generateForParrain')
                ->label('Générer un code pour un parrain')
                ->icon('heroicon-m-plus')
                ->form([
                    Forms\Components\Select::make('parrain_id')
                        ->label('Parrain')
                        ->searchable()
                        ->required()
                        ->options(
                            User::whereHas('roles', fn (Builder $q) => $q->where('role', 'parrain'))
                                ->pluck('pseudonyme', 'id')
                        ),
                    Forms\Components\TextInput::make('max_uses')
                        ->label('Max utilisations')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(100)
                        ->default(1),
                    Forms\Components\DatePicker::make('expires_at')
                        ->label('Expiration')
                        ->default(now()->addDays(30)),
                ])
                ->action(function (array $data) {
                    $hasMaster = InvitationCode::where('parrain_id', $data['parrain_id'])
                        ->where('is_master_code', true)
                        ->whereNotIn('status', ['revoked', 'expired'])
                        ->exists();

                    if ($hasMaster) {
                        Notification::make()
                            ->title('Ce parrain possède déjà un code master actif.')
                            ->danger()
                            ->send();

                        return;
                    }

                    InvitationCode::create([
                        'code' => 'POPP-' . Str::upper(Str::random(8)),
                        'status' => 'active',
                        'is_master_code' => true,
                        'parrain_id' => $data['parrain_id'],
                        'max_uses' => $data['max_uses'] ?? null,
                        'current_uses' => 0,
                        'expires_at' => $data['expires_at'] ?? null,
                    ]);
                    $this->notify('success', 'Code POPP généré pour le parrain.');
                }),
        ];
    }
}
