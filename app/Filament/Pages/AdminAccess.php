<?php

namespace App\Filament\Pages;

use App\Models\User;
use App\Models\UserRole;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Log;
use UnitEnum;
use BackedEnum;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class AdminAccess extends Page implements Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static UnitEnum|string|null $navigationGroup = 'Utilisateurs';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-lock-closed';

    protected static ?string $navigationLabel = 'Accès Admin (RBC)';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Gestion des accès admin';

    protected string $view = 'filament.pages.admin-access';

    public static function canAccess(): bool
    {
        $user = Auth::user();

        return $user?->isSuperAdmin() ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(User::query()->with('roles'))
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'En attente',
                        'active' => 'Actif',
                        'suspended' => 'Suspendu',
                    ]),
                SelectFilter::make('is_admin')
                    ->label('Admin')
                    ->options([
                        '1' => 'Admin',
                        '0' => 'Non admin',
                    ])
                    ->query(function ($query, $data) {
                        if (($data['value'] ?? null) === '1') {
                            $query->whereHas('roles', fn ($q) => $q->where('role', 'admin'));
                        } elseif (($data['value'] ?? null) === '0') {
                            $query->whereDoesntHave('roles', fn ($q) => $q->where('role', 'admin'));
                        }
                    }),
            ])
            ->columns([
                TextColumn::make('pseudonyme')
                    ->label('Pseudonyme')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('telephone')
                    ->label('Téléphone')
                    ->searchable(),
                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'active',
                        'danger' => 'suspended',
                    ]),
                IconColumn::make('is_admin')
                    ->label('Admin')
                    ->boolean()
                    ->state(fn (User $record) => $record->isAdmin()),
                IconColumn::make('is_parrain')
                    ->label('Parrain')
                    ->boolean()
                    ->state(fn (User $record) => $record->isParrain()),
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->actions([
                Action::make('grantAdmin')
                    ->label('Donner accès admin')
                    ->icon('heroicon-m-key')
                    ->color('success')
                    ->visible(fn (User $record) => ! $record->isAdmin())
                    ->requiresConfirmation()
                    ->action(function (User $record) {
                        UserRole::firstOrCreate(['user_id' => $record->id, 'role' => 'admin']);
                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'grant_admin',
                            'subject_type' => User::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('Admin role granted', ['user_id' => $record->id, 'by' => auth()->id()]);
                    }),
                Action::make('revokeAdmin')
                    ->label('Retirer accès admin')
                    ->icon('heroicon-m-shield-exclamation')
                    ->color('danger')
                    ->visible(fn (User $record) => $record->isAdmin())
                    ->requiresConfirmation()
                    ->action(function (User $record) {
                        $record->roles()->where('role', 'admin')->delete();
                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'revoke_admin',
                            'subject_type' => User::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('Admin role revoked', ['user_id' => $record->id, 'by' => auth()->id()]);
                    }),
            ]);
    }
}
