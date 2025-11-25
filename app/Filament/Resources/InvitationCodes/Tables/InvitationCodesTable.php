<?php

namespace App\Filament\Resources\InvitationCodes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InvitationCodesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID'),
                TextColumn::make('code')
                    ->searchable(),
                BadgeColumn::make('status')
                    ->colors([
                        'success' => 'active',
                        'warning' => 'unused',
                        'danger' => 'revoked',
                        'gray' => 'expired',
                        'primary' => 'used',
                    ]),
                IconColumn::make('is_master_code')
                    ->label('Master')
                    ->boolean()
                    ->trueIcon('heroicon-m-star')
                    ->trueColor('warning'),
                TextColumn::make('parrain.pseudonyme')
                    ->label('Parrain')
                    ->searchable(),
                TextColumn::make('generated_by'),
                TextColumn::make('used_by'),
                TextColumn::make('expires_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('max_uses')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('current_uses')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('parrain.id')
                    ->searchable(),
                IconColumn::make('is_master_code')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'unused' => 'Non utilisé',
                        'active' => 'Actif',
                        'used' => 'Utilisé',
                        'expired' => 'Expiré',
                        'revoked' => 'Révoqué',
                    ]),
                SelectFilter::make('is_master_code')
                    ->label('Code master')
                    ->options([
                        1 => 'Oui',
                        0 => 'Non',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('revoke')
                    ->label('Révoquer')
                    ->icon('heroicon-m-x-mark')
                    ->color('danger')
                    ->visible(fn ($record) => !in_array($record->status, ['revoked', 'expired']))
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['status' => 'revoked'])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    Action::make('bulkRevoke')
                        ->label('Révoquer la sélection')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn (array $records) => collect($records)->each->update(['status' => 'revoked'])),
                ]),
            ]);
    }
}
