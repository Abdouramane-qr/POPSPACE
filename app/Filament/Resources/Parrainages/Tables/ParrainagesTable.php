<?php

namespace App\Filament\Resources\Parrainages\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Log;
use App\Models\ActivityLog;

class ParrainagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('parrain.pseudonyme')
                    ->label('Parrain')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-o-user-group')
                    ->url(fn ($record) => \App\Filament\Resources\Parrains\ParrainResource::getUrl('edit', ['record' => $record->parrain])),

                TextColumn::make('filleul.pseudonyme')
                    ->label('Filleul')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-o-user')
                    ->description(fn ($record) => $record->filleul->email),

                TextColumn::make('invitationCode.code')
                    ->label('Code utilisé')
                    ->searchable()
                    ->badge()
                    ->color('primary')
                    ->copyable(),

                TextColumn::make('commission_rate')
                    ->label('Taux de commission')
                    ->sortable()
                    ->suffix('%')
                    ->badge()
                    ->color('success'),

                BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'success' => 'active',
                        'warning' => 'inactive',
                        'danger' => 'suspended',
                    ])
                    ->sortable(),

                TextColumn::make('parrainee_at')
                    ->label('Parrainé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('total_commissions')
                    ->label('Commissions totales')
                    ->getStateUsing(function ($record) {
                        return number_format($record->commissions()->sum('commission_amount'), 0, ',', ' ');
                    })
                    ->suffix(' FCFA')
                    ->sortable(query: function ($query, $direction) {
                        return $query->withSum('commissions as total_commissions', 'commission_amount')
                            ->orderBy('total_commissions', $direction);
                    }),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'active' => 'Actif',
                        'inactive' => 'Inactif',
                        'suspended' => 'Suspendu',
                    ]),

                SelectFilter::make('parrain_id')
                    ->label('Parrain')
                    ->relationship('parrain', 'pseudonyme'),
            ])
            ->recordActions([
                ViewAction::make(),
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
                            'action' => 'parrainage_suspend',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('Parrainage suspended', ['id' => $record->id, 'by' => auth()->id()]);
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
                            'action' => 'parrainage_activate',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('Parrainage activated', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
                Action::make('deactivate')
                    ->label('Mettre inactif')
                    ->icon('heroicon-m-stop')
                    ->color('gray')
                    ->visible(fn ($record) => $record->status !== 'inactive')
                    ->action(function ($record) {
                        $record->update(['status' => 'inactive']);
                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'parrainage_deactivate',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('Parrainage deactivated', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
