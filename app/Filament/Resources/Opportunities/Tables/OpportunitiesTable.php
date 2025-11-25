<?php

namespace App\Filament\Resources\Opportunities\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Opportunity;
use App\Models\ActivityLog;
use Filament\Tables\Table;

class OpportunitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID'),
                TextColumn::make('brand.pseudonyme')
                    ->label('Marque')
                    ->searchable(),
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('sector')
                    ->searchable(),
                TextColumn::make('budget_min')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('budget_max')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('currency')
                    ->searchable(),
                TextColumn::make('deadline')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('spots_total')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('spots_filled')
                    ->numeric()
                    ->sortable(),
                BadgeColumn::make('approval_status')
                    ->label('Approbation')
                    ->colors([
                        'warning' => 'pending_parrain',
                        'info' => 'pending_admin',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ]),
                IconColumn::make('is_featured')
                    ->boolean(),
                TextColumn::make('published_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('expires_at')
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
                TextColumn::make('campaign_type'),
                BadgeColumn::make('status')
                    ->colors([
                        'gray' => 'draft',
                        'primary' => 'active',
                        'warning' => 'paused',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ]),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Brouillon',
                        'active' => 'Active',
                        'paused' => 'En pause',
                        'completed' => 'Terminée',
                        'cancelled' => 'Annulée',
                    ]),
                SelectFilter::make('approval_status')
                    ->options([
                        'pending_parrain' => 'En attente parrain',
                        'pending_admin' => 'En attente admin',
                        'approved' => 'Approuvée',
                        'rejected' => 'Rejetée',
                    ]),
                SelectFilter::make('campaign_type')
                    ->options([
                        'story' => 'Story',
                        'post' => 'Post',
                        'video' => 'Vidéo',
                        'event' => 'Événement',
                    ]),
                SelectFilter::make('sector')
                    ->options(fn () => Opportunity::query()
                        ->select('sector')
                        ->distinct()
                        ->pluck('sector', 'sector')
                        ->filter()
                        ->toArray()),
                Filter::make('deadline_passed')
                    ->label('Deadline dépassée')
                    ->query(fn (Builder $query) => $query->where('deadline', '<', now())),
                Filter::make('featured')
                    ->label('Mise en avant')
                    ->query(fn (Builder $query) => $query->where('is_featured', true)),
                Filter::make('budget_500k')
                    ->label('Budget >= 500k FCFA')
                    ->query(fn (Builder $query) => $query->where('budget_max', '>=', 500000)),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('approve_admin')
                    ->label('Approuver & publier')
                    ->icon('heroicon-m-check')
                    ->color('success')
                    ->visible(fn ($record) => in_array($record->approval_status, ['pending_admin']))
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update([
                            'approval_status' => 'approved',
                            'status' => 'active',
                            'approved_by_admin' => auth()->id(),
                            'published_at' => now(),
                        ]);

                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'campaign_approved_admin',
                            'subject_type' => Opportunity::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                    }),
                Action::make('reject_admin')
                    ->label('Rejeter')
                    ->icon('heroicon-m-x-mark')
                    ->color('danger')
                    ->visible(fn ($record) => in_array($record->approval_status, ['pending_admin', 'pending_parrain']))
                    ->form([
                        Textarea::make('review_notes')
                            ->label('Motif du rejet')
                            ->required()
                            ->maxLength(2000),
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'approval_status' => 'rejected',
                            'approved_by_admin' => auth()->id(),
                            'review_notes' => $data['review_notes'],
                            'status' => 'draft',
                        ]);

                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'campaign_rejected_admin',
                            'subject_type' => Opportunity::class,
                            'subject_id' => $record->id,
                            'properties' => ['review_notes' => $data['review_notes']],
                        ]);
                    }),
                Action::make('activate')
                    ->label('Publier')
                    ->icon('heroicon-m-megaphone')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => in_array($record->status, ['draft', 'paused']))
                    ->action(fn ($record) => $record->update(['status' => 'active', 'published_at' => now()])),
                Action::make('pause')
                    ->label('Mettre en pause')
                    ->icon('heroicon-m-pause')
                    ->color('warning')
                    ->visible(fn ($record) => $record->status === 'active')
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['status' => 'paused'])),
                Action::make('cancel')
                    ->label('Annuler')
                    ->icon('heroicon-m-x-mark')
                    ->color('danger')
                    ->visible(fn ($record) => in_array($record->status, ['active', 'paused', 'draft']))
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['status' => 'cancelled'])),
                Action::make('feature')
                    ->label('Mettre en avant')
                    ->icon('heroicon-m-star')
                    ->color('primary')
                    ->visible(fn ($record) => !$record->is_featured)
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['is_featured' => true])),
                Action::make('unfeature')
                    ->label('Retirer mise en avant')
                    ->icon('heroicon-m-star')
                    ->color('gray')
                    ->visible(fn ($record) => $record->is_featured)
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['is_featured' => false])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
