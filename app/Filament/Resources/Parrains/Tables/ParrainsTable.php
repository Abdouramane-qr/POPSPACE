<?php

namespace App\Filament\Resources\Parrains\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ParrainsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pseudonyme')
                    ->label('Pseudonyme')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable()
                    ->icon('heroicon-o-user'),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('telephone')
                    ->label('Téléphone')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('masterCode.code')
                    ->label('Code POPP')
                    ->getStateUsing(function ($record) {
                        return $record->codesParrain()
                            ->where('is_master_code', true)
                            ->first()
                            ?->code ?? 'Aucun';
                    })
                    ->badge()
                    ->color('primary')
                    ->copyable()
                    ->copyMessage('Code POPP copié!')
                    ->weight('bold'),

                TextColumn::make('filleuls_count')
                    ->label('Filleuls')
                    ->counts('filleuls')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'gray'),

                TextColumn::make('master_code_uses')
                    ->label('Utilisations')
                    ->getStateUsing(function ($record) {
                        $code = $record->codesParrain()
                            ->where('is_master_code', true)
                            ->first();
                        return $code ? $code->current_uses . '/∞' : '-';
                    })
                    ->badge()
                    ->color('info'),

                BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'success' => 'active',
                        'danger' => 'suspended',
                        'warning' => 'inactive',
                        'gray' => 'pending',
                    ])
                    ->sortable(),

                IconColumn::make('email_verified')
                    ->label('Email vérifié')
                    ->boolean()
                    ->sortable(),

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
                        'pending' => 'En attente',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('activate')
                    ->label('Activer')
                    ->color('success')
                    ->icon('heroicon-m-check')
                    ->visible(fn ($record) => $record->status !== 'active')
                    ->action(fn ($record) => $record->update(['status' => 'active'])),
                Action::make('suspend')
                    ->label('Suspendre')
                    ->color('danger')
                    ->icon('heroicon-m-pause')
                    ->visible(fn ($record) => $record->status !== 'suspended')
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['status' => 'suspended'])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
