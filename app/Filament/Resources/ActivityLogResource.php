<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages\ListActivityLogs;
use App\Models\ActivityLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use UnitEnum;
use Illuminate\Support\Facades\Auth;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static UnitEnum|string|null $navigationGroup = 'Utilisateurs';

    protected static ?string $navigationLabel = 'Journal des actions';

    protected static ?int $navigationSort = 10;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.pseudonyme')
                    ->label('Effectué par')
                    ->searchable(),
                BadgeColumn::make('action')
                    ->label('Action')
                    ->colors([
                        'success' => fn ($state) => str_contains($state, 'activate') || str_contains($state, 'grant'),
                        'danger' => fn ($state) => str_contains($state, 'revoke') || str_contains($state, 'reject') || str_contains($state, 'suspend') || str_contains($state, 'deactivate'),
                        'warning' => fn ($state) => str_contains($state, 'pending') || str_contains($state, 'request'),
                        'gray' => true,
                    ])
                    ->formatStateUsing(fn ($state) => str_replace('_', ' ', $state)),
                TextColumn::make('subject_type')
                    ->label('Objet')
                    ->limit(30),
                TextColumn::make('subject_id')
                    ->label('Objet ID')
                    ->limit(12),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('action')
                    ->options(fn () => ActivityLog::query()
                        ->select('action')
                        ->distinct()
                        ->pluck('action', 'action')
                        ->toArray()),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordUrl(null)
            ->paginated();
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityLogs::route('/'),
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

    public static function canViewAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }
}
