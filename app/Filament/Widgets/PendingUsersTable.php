<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Tables;
use Filament\Actions\Action as FilamentAction;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Facades\Log;
use App\Models\ActivityLog;

class PendingUsersTable extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Comptes en attente';

    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => User::query()->where('status', 'pending')->latest())
            ->columns([
                Tables\Columns\TextColumn::make('pseudonyme')
                    ->label('Pseudonyme')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('telephone')
                    ->label('Téléphone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Inscrit le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->actions([
                FilamentAction::make('activate')
                    ->label('Activer')
                    ->color('success')
                    ->icon('heroicon-m-check')
                    ->action(function (User $record) {
                        $record->update(['status' => 'active']);
                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'user_activate',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('User activated (widget)', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
                FilamentAction::make('suspend')
                    ->label('Suspendre')
                    ->color('danger')
                    ->icon('heroicon-m-pause')
                    ->requiresConfirmation()
                    ->action(function (User $record) {
                        $record->update(['status' => 'suspended']);
                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'user_suspend',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('User suspended (widget)', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
            ])
            ->emptyStateHeading('Aucun compte en attente');
    }
}
