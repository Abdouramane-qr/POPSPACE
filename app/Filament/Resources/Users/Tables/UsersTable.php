<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Log;
use App\Models\ActivityLog;
use App\Services\ParrainageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Mail\UserValidationMail;
use Illuminate\Support\Facades\Mail;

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
                TextColumn::make('profile.pays')
                    ->label('Pays')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('profile.ville')
                    ->label('Ville')
                    ->searchable(),
                TextColumn::make('profile.profession')
                    ->label('Profession')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'entrepreneur' => 'primary',
                        'fonctionnaire' => 'success',
                        'eleve' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('profile.genre')
                    ->label('Genre')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'H' => 'primary',
                        'F' => 'danger',
                        'H+F' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('profile.total_followers')
                    ->label('Audience')
                    ->numeric()
                    ->sortable()
                    ->suffix(' followers'),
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
                SelectFilter::make('pays')
                    ->label('Pays')
                    ->multiple()
                    ->options([
                        'BF' => 'Burkina Faso',
                        'CI' => 'Côte d’Ivoire',
                        'ML' => 'Mali',
                        'SN' => 'Sénégal',
                        'NE' => 'Niger',
                        'TG' => 'Togo',
                        'BJ' => 'Bénin',
                    ])
                    ->query(fn ($query, $data) => $query->whereHas('profile', function ($q) use ($data) {
                        if (empty($data['values'])) {
                            return;
                        }
                        $q->whereIn('pays', $data['values']);
                    })),
                SelectFilter::make('profession')
                    ->label('Profession')
                    ->options([
                        'eleve' => 'Élève',
                        'entrepreneur' => 'Entrepreneur',
                        'fonctionnaire' => 'Fonctionnaire',
                    ])
                    ->query(fn ($query, $data) => $query->whereHas('profile', function ($q) use ($data) {
                        if (! $data['value']) {
                            return;
                        }
                        $q->where('profession', $data['value']);
                    })),
                SelectFilter::make('genre')
                    ->label('Genre')
                    ->options([
                        'H' => 'Homme',
                        'F' => 'Femme',
                        'H+F' => 'Mixte',
                    ])
                    ->query(fn ($query, $data) => $query->whereHas('profile', function ($q) use ($data) {
                        if (! $data['value']) {
                            return;
                        }
                        $q->where('genre', $data['value']);
                    })),
                Filter::make('ville')
                    ->form([
                        \Filament\Forms\Components\TextInput::make('ville')
                            ->label('Ville contient'),
                    ])
                    ->query(fn ($query, $data) => $query->when($data['ville'] ?? null, function ($q) use ($data) {
                        $q->whereHas('profile', fn ($p) => $p->where('ville', 'like', '%' . $data['ville'] . '%'));
                    })),
                Filter::make('followers')
                    ->label('Followers')
                    ->form([
                        \Filament\Forms\Components\TextInput::make('min_followers')
                            ->label('Min')
                            ->numeric(),
                        \Filament\Forms\Components\TextInput::make('max_followers')
                            ->label('Max')
                            ->numeric(),
                    ])
                    ->query(function ($query, $data) {
                        $query->whereHas('profile', function ($q) use ($data) {
                            if ($data['min_followers'] ?? null) {
                                $q->where('total_followers', '>=', (int) $data['min_followers']);
                            }
                            if ($data['max_followers'] ?? null) {
                                $q->where('total_followers', '<=', (int) $data['max_followers']);
                            }
                        });
                    }),
                Filter::make('age_range')
                    ->label('Tranche d’âge')
                    ->form([
                        \Filament\Forms\Components\TextInput::make('min_age')
                            ->numeric()
                            ->label('Âge min'),
                        \Filament\Forms\Components\TextInput::make('max_age')
                            ->numeric()
                            ->label('Âge max'),
                    ])
                    ->query(function ($query, $data) {
                        $currentYear = Carbon::now()->year;
                        return $query->whereHas('profile', function ($q) use ($data, $currentYear) {
                            if ($data['min_age'] ?? null) {
                                $q->where('annee_naissance', '<=', $currentYear - (int) $data['min_age']);
                            }
                            if ($data['max_age'] ?? null) {
                                $q->where('annee_naissance', '>=', $currentYear - (int) $data['max_age']);
                            }
                        });
                    }),
                Filter::make('has_parrain')
                    ->label('Avec code POPP')
                    ->query(fn ($query) => $query->whereHas('parrainage')),
                Filter::make('pending_only')
                    ->label('En attente')
                    ->query(fn ($query) => $query->where('status', 'pending')),
                Filter::make('story_views')
                    ->label('Vues stories (par réseau)')
                    ->form([
                        \Filament\Forms\Components\Select::make('platform')
                            ->label('Réseau')
                            ->options([
                                'instagram' => 'Instagram',
                                'snapchat' => 'Snapchat',
                                'whatsapp' => 'WhatsApp',
                                'facebook' => 'Facebook',
                                'youtube' => 'YouTube',
                            ]),
                        \Filament\Forms\Components\TextInput::make('min_views')
                            ->numeric()
                            ->label('Vues min'),
                        \Filament\Forms\Components\TextInput::make('max_views')
                            ->numeric()
                            ->label('Vues max'),
                    ])
                    ->query(function ($query, $data) {
                        $query->whereHas('socialAccounts', function ($q) use ($data) {
                            if (!empty($data['platform'])) {
                                $q->where('platform', $data['platform']);
                            }
                            if (!empty($data['min_views'])) {
                                $q->where('story_views_count', '>=', (int) $data['min_views']);
                            }
                            if (!empty($data['max_views'])) {
                                $q->where('story_views_count', '<=', (int) $data['max_views']);
                            }
                        });
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->label('Supprimer')
                    ->visible(fn ($record) => ! $record->isAdmin() && ! $record->isSuperAdmin()),
                Action::make('promoteParrain')
                    ->label('Transformer en POP PARRAIN')
                    ->icon('heroicon-m-sparkles')
                    ->color('primary')
                    ->visible(fn ($record) => ! $record->isParrain() && ! $record->isAdmin())
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        DB::transaction(function () use ($record) {
                            if (! $record->roles()->where('role', 'parrain')->exists()) {
                                $record->roles()->create(['role' => 'parrain']);
                            }

                            app(ParrainageService::class)->generateCodeForParrain(
                                $record->id,
                                null,
                                null,
                                true
                            );

                            ActivityLog::create([
                                'user_id' => auth()->id(),
                                'action' => 'user_promoted_parrain',
                                'subject_type' => $record::class,
                                'subject_id' => $record->id,
                                'properties' => [],
                            ]);
                        });

                        Log::info('User promoted to POP PARRAIN', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
                Action::make('promoteAdmin')
                    ->label('Donner les droits Admin')
                    ->icon('heroicon-m-shield-check')
                    ->color('secondary')
                    ->visible(fn ($record) => ! $record->isAdmin())
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        DB::transaction(function () use ($record) {
                            if (! $record->roles()->where('role', 'admin')->exists()) {
                                $record->roles()->create(['role' => 'admin']);
                            }

                            ActivityLog::create([
                                'user_id' => auth()->id(),
                                'action' => 'user_promoted_admin',
                                'subject_type' => $record::class,
                                'subject_id' => $record->id,
                                'properties' => [],
                            ]);
                        });

                        Log::info('User promoted to admin', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
                Action::make('validateWithQuota')
                    ->label('Valider + Quotas')
                    ->icon('heroicon-m-check-badge')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->form([
                        \Filament\Forms\Components\TextInput::make('daily_views_quota')
                            ->label('Quota global vues/jour')
                            ->numeric()
                            ->required()
                            ->minValue(0),
                        \Filament\Forms\Components\Textarea::make('platform_views_quota')
                            ->label('Quota par réseau (JSON)')
                            ->placeholder('{"instagram": 3000, "whatsapp": 1500}')
                            ->rows(3),
                        \Filament\Forms\Components\TextInput::make('estimated_earning')
                            ->label('Estimation financière (FCFA/jour)')
                            ->numeric()
                            ->required()
                            ->minValue(0),
                    ])
                    ->action(function ($record, array $data) {
                        $platformQuota = [];
                        if (!empty($data['platform_views_quota'])) {
                            $decoded = json_decode($data['platform_views_quota'], true);
                            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                $platformQuota = $decoded;
                            }
                        }

                        DB::transaction(function () use ($record, $data, $platformQuota) {
                            $profile = $record->profile ?: $record->profile()->create();
                            $profile->daily_views_quota = (int) $data['daily_views_quota'];
                            $profile->estimated_earning = (int) $data['estimated_earning'];
                            $profile->platform_views_quota = $platformQuota;
                            $profile->save();

                            $record->update(['status' => 'active']);

                            ActivityLog::create([
                                'user_id' => auth()->id(),
                                'action' => 'user_validated_with_quota',
                                'subject_type' => $record::class,
                                'subject_id' => $record->id,
                                'properties' => [
                                    'daily_views_quota' => $data['daily_views_quota'],
                                    'estimated_earning' => $data['estimated_earning'],
                                    'platform_views_quota' => $platformQuota,
                                ],
                            ]);
                        });

                        // Envoi email
                        if (!empty($record->email)) {
                            Mail::to($record->email)->queue(new UserValidationMail(
                                $record,
                                (int) $data['daily_views_quota'],
                                $platformQuota,
                                (int) $data['estimated_earning']
                            ));
                        }

                        Log::info('User validated with quota', [
                            'id' => $record->id,
                            'by' => auth()->id(),
                            'quota' => $data['daily_views_quota'],
                            'estimated' => $data['estimated_earning'],
                        ]);
                    }),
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
