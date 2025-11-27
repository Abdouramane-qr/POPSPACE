<?php

namespace App\Filament\Resources\PaymentRequests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Log;
use App\Models\ActivityLog;
use App\Models\Payment;
use Filament\Forms;
use App\Services\Payments\PaymentGateway;
use App\Services\PaymentService;

class PaymentRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID'),
                TextColumn::make('user.id')
                    ->searchable(),
                TextColumn::make('amount_requested')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('amount_available')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('recipient_phone')
                    ->searchable(),
                BadgeColumn::make('method')
                    ->label('Méthode')
                    ->colors([
                        'warning' => 'orange_money',
                        'primary' => 'moov_money',
                        'info' => 'wave',
                        'success' => 'coris_money',
                    ])
                    ->formatStateUsing(function (?string $state): string {
                        return match ($state) {
                            'orange_money' => 'Orange Money',
                            'moov_money' => 'Moov Money',
                            'wave' => 'Wave',
                            'coris_money' => 'Coris Money',
                            default => 'N/A',
                        };
                    })
                    ->sortable(),
                TextColumn::make('reviewed_by'),
                TextColumn::make('reviewed_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('payment.id')
                    ->searchable(),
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
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                        'primary' => 'paid',
                    ]),
                TextColumn::make('amount_reserved')
                    ->label('Montant réservé')
                    ->formatStateUsing(fn ($record) => number_format($record->amount_requested) . ' FCFA')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'En attente',
                        'approved' => 'Approuvé',
                        'rejected' => 'Rejeté',
                        'paid' => 'Payé',
                    ]),
                SelectFilter::make('method')
                    ->label('Méthode de paiement')
                    ->options([
                        'orange_money' => 'Orange Money',
                        'moov_money' => 'Moov Money',
                        'coris_money' => 'Coris Money',
                        'wave' => 'Wave',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('approve')
                    ->icon('heroicon-m-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(function ($record) {
                        $record->update(['status' => 'approved', 'reviewed_by' => auth()->id(), 'reviewed_at' => now()]);
                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'payment_request_approved',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('Payment request approved', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
                Action::make('reject')
                    ->icon('heroicon-m-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => in_array($record->status, ['pending', 'approved']))
                    ->action(function ($record) {
                        $record->update(['status' => 'rejected', 'reviewed_by' => auth()->id(), 'reviewed_at' => now()]);
                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'payment_request_rejected',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);
                        Log::info('Payment request rejected', ['id' => $record->id, 'by' => auth()->id()]);
                    }),
                Action::make('markFailed')
                    ->icon('heroicon-m-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => in_array($record->status, ['approved', 'pending']))
                    ->action(function ($record, array $data) {
                        $record->update([
                            'status' => 'rejected',
                            'rejection_reason' => 'Marqué échoué par admin',
                            'reviewed_by' => auth()->id(),
                            'reviewed_at' => now(),
                        ]);

                        if ($record->user_id && $record->amount_requested) {
                            // Refund reserved balance
                            app(PaymentService::class)
                                ->getUserBalance($record->user_id)
                                ->refundRejectedWithdrawal($record->amount_requested);
                        }

                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'payment_request_failed_manual',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [],
                        ]);

                        Log::info('Payment request manually failed', [
                            'id' => $record->id,
                            'by' => auth()->id(),
                        ]);
                    }),
                Action::make('markPaid')
                    ->icon('heroicon-m-banknotes')
                    ->color('primary')
                    ->visible(fn ($record) => $record->status === 'approved')
                    ->form([
                        Forms\Components\Select::make('method')
                            ->label('Méthode de paiement')
                            ->options([
                                'orange_money' => 'Orange Money',
                                'moov_money' => 'Moov Money',
                                'coris_money' => 'Coris Money',
                                'wave' => 'Wave',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('transaction_id')
                            ->label('Transaction ID')
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        $gateway = app(PaymentGateway::class);

                        // Créer un paiement en processing
                        $payment = Payment::create([
                            'user_id' => $record->user_id,
                            'type' => 'withdrawal',
                            'amount' => $record->amount_requested,
                            'currency' => 'FCFA',
                            'method' => $data['method'],
                            'recipient_phone' => $record->recipient_phone,
                            'status' => 'processing',
                            'processed_by' => auth()->id(),
                            'processed_at' => now(),
                        ]);

                        $response = $gateway->processWithdrawal(
                            $record->user,
                            $record->amount_requested,
                            $record->recipient_phone,
                            $data['method']
                        );

                        if (! $response->success) {
                            $payment->update([
                                'status' => 'failed',
                                'failure_reason' => $response->message ?? 'Paiement échoué',
                            ]);

                            ActivityLog::create([
                                'user_id' => auth()->id(),
                                'action' => 'payment_request_failed',
                                'subject_type' => $record::class,
                                'subject_id' => $record->id,
                                'properties' => [
                                    'payment_id' => $payment->id,
                                    'method' => $data['method'],
                                    'error' => $response->message,
                                ],
                            ]);

                            Log::error('Payment request failed', [
                                'id' => $record->id,
                                'payment_id' => $payment->id,
                                'by' => auth()->id(),
                                'error' => $response->message,
                            ]);

                            return;
                        }

                        $transactionId = $response->transactionId ?? $data['transaction_id'];

                        $payment->update([
                            'status' => 'completed',
                            'transaction_id' => $transactionId,
                            'completed_at' => now(),
                        ]);

                        $record->update([
                            'status' => 'paid',
                            'reviewed_by' => auth()->id(),
                            'reviewed_at' => now(),
                            'payment_id' => $payment->id,
                        ]);

                        ActivityLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'payment_request_paid',
                            'subject_type' => $record::class,
                            'subject_id' => $record->id,
                            'properties' => [
                                'payment_id' => $payment->id,
                                'method' => $data['method'],
                                'transaction_id' => $transactionId,
                                'gateway_message' => $response->message,
                            ],
                        ]);

                        Log::info('Payment request marked paid', [
                            'id' => $record->id,
                            'by' => auth()->id(),
                            'payment_id' => $payment->id,
                            'method' => $data['method'],
                            'transaction_id' => $transactionId,
                        ]);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
