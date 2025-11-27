<?php

namespace App\Filament\Resources\Leads;

use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Models\Lead;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Tables\Filters\SelectFilter;
use UnitEnum;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-envelope-open';

    protected static UnitEnum|string|null $navigationGroup = 'Marketing';

    protected static ?string $navigationLabel = 'Leads';

    protected static ?string $modelLabel = 'lead';

    protected static ?string $pluralModelLabel = 'leads';

    protected static ?int $navigationSort = 30;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Téléphone')
                    ->searchable(),
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->colors([
                        'primary' => ['brand'],
                        'success' => ['influencer'],
                        'warning' => ['parrain'],
                    ])
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'brand' => 'Marque/Agence',
                        'influencer' => 'Influenceur',
                        'parrain' => 'POP Parrain',
                        default => $state,
                    })
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->colors([
                        'success' => 'processed',
                        'warning' => 'pending',
                    ])
                    ->formatStateUsing(fn (string $state) => $state === 'processed' ? 'Traité' : 'En attente')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'brand' => 'Marque/Agence',
                        'influencer' => 'Influenceur',
                        'parrain' => 'POP Parrain',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'En attente',
                        'processed' => 'Traité',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordUrl(null)
            ->actions([
                Action::make('mark_processed')
                    ->label('Marquer traité')
                    ->visible(fn (Lead $record) => $record->status !== 'processed')
                    ->color('success')
                    ->action(fn (Lead $record) => $record->update(['status' => 'processed'])),
                Action::make('mark_pending')
                    ->label('Remettre en attente')
                    ->visible(fn (Lead $record) => $record->status !== 'pending')
                    ->color('warning')
                    ->action(fn (Lead $record) => $record->update(['status' => 'pending'])),
            ])
            ->bulkActions([
                BulkAction::make('bulk_processed')
                    ->label('Marquer traité')
                    ->color('success')
                    ->action(fn ($records) => $records->each->update(['status' => 'processed'])),
                BulkAction::make('bulk_pending')
                    ->label('Remettre en attente')
                    ->color('warning')
                    ->action(fn ($records) => $records->each->update(['status' => 'pending'])),
            ])
            ->headerActions([
                Action::make('export')
                    ->label('Exporter CSV')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(route('leads.export'))
                    ->openUrlInNewTab(),
            ])
            ->paginated();
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLeads::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }
}
