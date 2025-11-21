<?php

namespace App\Filament\Resources\Parrainages\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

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
            ])
            ->defaultSort('created_at', 'desc');
    }
}
