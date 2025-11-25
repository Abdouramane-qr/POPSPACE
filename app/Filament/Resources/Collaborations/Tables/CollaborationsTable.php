<?php

namespace App\Filament\Resources\Collaborations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CollaborationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID'),
                TextColumn::make('application.id')
                    ->searchable(),
                TextColumn::make('opportunity.title')
                    ->searchable(),
                TextColumn::make('user.pseudonyme')
                    ->label('Influenceur')
                    ->searchable(),
                TextColumn::make('brand.pseudonyme')
                    ->label('Marque')
                    ->searchable(),
                TextColumn::make('agreed_budget')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('payment_date')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('contract_signed_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('started_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('completed_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('rating_by_brand')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('rating_by_influencer')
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
                BadgeColumn::make('status')
                    ->colors([
                        'primary' => 'in_progress',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ]),
                BadgeColumn::make('payment_status')
                    ->colors([
                        'warning' => 'pending',
                        'primary' => 'processing',
                        'success' => 'paid',
                    ]),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'in_progress' => 'En cours',
                        'completed' => 'Terminée',
                        'cancelled' => 'Annulée',
                    ]),
                SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Paiement en attente',
                        'processing' => 'Paiement en cours',
                        'paid' => 'Paiement effectué',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('complete')
                    ->label('Marquer terminée')
                    ->icon('heroicon-m-check')
                    ->color('success')
                    ->visible(fn ($record) => $record->status !== 'completed')
                    ->action(fn ($record) => $record->update(['status' => 'completed', 'completed_at' => now()])),
                Action::make('cancel')
                    ->label('Annuler')
                    ->icon('heroicon-m-x-mark')
                    ->color('danger')
                    ->visible(fn ($record) => $record->status !== 'cancelled')
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['status' => 'cancelled'])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
