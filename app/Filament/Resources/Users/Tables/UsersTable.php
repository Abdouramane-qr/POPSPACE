<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Log;
use App\Models\ActivityLog;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID'),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('pseudonyme')
                    ->searchable(),
                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'active',
                        'danger' => 'suspended',
                    ])
                    ->icon('heroicon-m-adjustments-horizontal'),
                IconColumn::make('email_verified')
                    ->boolean(),
                IconColumn::make('profile_completed')
                    ->boolean(),
                TextColumn::make('invitation_code')
                    ->searchable(),
                TextColumn::make('roles.role')
                    ->label('Rôle')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'admin' => 'primary',
                        'parrain' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('last_login_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('two_factor_confirmed_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('telephone')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'En attente',
                        'active' => 'Actif',
                        'suspended' => 'Suspendu',
                    ]),
                SelectFilter::make('role')
                    ->label('Rôle')
                    ->options([
                        'admin' => 'Admin',
                        'parrain' => 'Parrain',
                        'user' => 'Influenceur',
                    ])
                    ->query(function ($query, $data) {
                        if (!$data['value'] ?? false) {
                            return $query;
                        }

                        return $query->whereHas('roles', fn ($q) => $q->where('role', $data['value']));
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->label('Supprimer')
                    ->visible(fn ($record) => ! $record->isAdmin() && ! $record->isSuperAdmin()),
                Action::make('activate')
                    ->label('Activer')
                    ->icon('heroicon-m-check')
                    ->color('success')
                    ->visible(fn ($record) => $record->status !== 'active')
                    ->action(function ($record) {
                        $record->update(['status' => 'active']);
                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'user_activate',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('User activated', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
                Action::make('suspend')
                    ->label('Suspendre')
                    ->icon('heroicon-m-pause')
                    ->color('danger')
                    ->visible(fn ($record) => $record->status !== 'suspended')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['status' => 'suspended']);
                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'user_suspend',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('User suspended', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
                Action::make('setPending')
                    ->label('Mettre en attente')
                    ->icon('heroicon-m-clock')
                    ->color('warning')
                    ->visible(fn ($record) => $record->status !== 'pending')
                    ->action(function ($record) {
                        $record->update(['status' => 'pending']);
                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'user_pending',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('User set pending', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // Suppression globale désactivée pour éviter d'effacer des admins par erreur
                ]),
            ]);
    }
}
