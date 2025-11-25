<?php

namespace App\Filament\Widgets;

use App\Models\PaymentRequest;
use Filament\Actions\Action as FilamentAction;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Facades\Log;
use App\Models\ActivityLog;

class PendingPaymentRequestsTable extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Retraits en attente';

    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => PaymentRequest::query()->where('status', 'pending')->latest())
            ->columns([
                Tables\Columns\TextColumn::make('user.pseudonyme')
                    ->label('Utilisateur')
                    ->searchable(),
                Tables\Columns\TextColumn::make('amount_requested')
                    ->label('Montant')
                    ->money('XOF')
                    ->sortable(),
                Tables\Columns\TextColumn::make('recipient_phone')
                    ->label('Téléphone'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Demandé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->actions([
                FilamentAction::make('approve')
                    ->label('Approuver')
                    ->color('success')
                    ->icon('heroicon-m-check')
                    ->action(function (PaymentRequest $record) {
                        $record->update([
                            'status' => 'approved',
                            'reviewed_by' => auth()->id(),
                            'reviewed_at' => now(),
                        ]);
                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'payment_request_approved',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('Payment request approved (widget)', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
                FilamentAction::make('reject')
                    ->label('Rejeter')
                    ->color('danger')
                    ->icon('heroicon-m-x-mark')
                    ->requiresConfirmation()
                    ->action(function (PaymentRequest $record) {
                        $record->update([
                            'status' => 'rejected',
                            'reviewed_by' => auth()->id(),
                            'reviewed_at' => now(),
                        ]);
                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'payment_request_rejected',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('Payment request rejected (widget)', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
            ])
            ->emptyStateHeading('Aucun retrait en attente');
    }
}
