<?php

namespace App\Filament\Resources\PopStars\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PopStarsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pseudonyme')
                    ->label('Pseudonyme')
                    ->formatStateUsing(fn ($state, $record) => $state ?? ($record->prenoms . ' ' . $record->nom))
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('whatsapp_number')
                    ->label('WhatsApp')
                    ->copyable(),
                BadgeColumn::make('category')
                    ->label('Catégorie')
                    ->colors([
                        'primary' => 'personnalite_publique',
                        'warning' => 'personnalite_religieuse',
                        'success' => 'artiste_musicien',
                        'info' => 'artiste_culturel',
                        'gray' => 'influenceur_generaliste',
                        'danger' => 'influenceur_mode',
                    ])
                    ->formatStateUsing(function ($state) {
                        return match ($state) {
                            'personnalite_publique' => 'Personnalité publique',
                            'personnalite_religieuse' => 'Personnalité religieuse',
                            'artiste_musicien' => 'Artiste musicien',
                            'artiste_culturel' => 'Artiste culturel',
                            'influenceur_generaliste' => 'Influenceur généraliste',
                            'influenceur_mode' => 'Influenceur mode',
                            default => $state,
                        };
                    })
                    ->sortable(),
                TextColumn::make('fee_visual')
                    ->label('Cachet visuel')
                    ->suffix(' FCFA')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('fee_video')
                    ->label('Cachet vidéo')
                    ->suffix(' FCFA')
                    ->numeric()
                    ->sortable(),
                BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'success' => 'active',
                        'gray' => 'inactive',
                        'danger' => 'suspended',
                    ])
                    ->sortable(),
                TextColumn::make('ville')
                    ->label('Ville')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Catégorie')
                    ->options([
                        'personnalite_publique' => 'Personnalité publique',
                        'personnalite_religieuse' => 'Personnalité religieuse',
                        'artiste_musicien' => 'Artiste musicien',
                        'artiste_culturel' => 'Artiste culturel',
                        'influenceur_generaliste' => 'Influenceur généraliste',
                        'influenceur_mode' => 'Influenceur mode',
                    ]),
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'active' => 'Actif',
                        'inactive' => 'Inactif',
                        'suspended' => 'Suspendu',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
