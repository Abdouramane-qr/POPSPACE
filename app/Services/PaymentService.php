<?php

namespace App\Services;

use App\Models\UserBalance;
use App\Models\Payment;
use App\Models\PaymentRequest;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * PaymentService
 *
 * Service to manage payments, earnings, and withdrawals.
 */
class PaymentService
{
    /**
     * Minimum withdrawal amount in FCFA
     */
    const MIN_WITHDRAWAL_AMOUNT = 5000;

    /**
     * Get or create user balance
     *
     * @param string $userId
     * @return UserBalance
     */
    public function getUserBalance(string $userId): UserBalance
    {
        return UserBalance::firstOrCreate(
            ['user_id' => $userId],
            [
                'available_balance' => 0,
                'pending_balance' => 0,
                'total_earned' => 0,
                'total_withdrawn' => 0,
            ]
        );
    }

    /**
     * Add earnings after collaboration validation
     *
     * @param string $userId
     * @param int $amount Amount in FCFA
     * @param string $collaborationId
     * @return Payment
     * @throws \Exception
     */
    public function addEarnings(string $userId, int $amount, string $collaborationId): Payment
    {
        try {
            DB::beginTransaction();

            // Get or create balance
            $balance = $this->getUserBalance($userId);

            // Create pending payment
            $payment = Payment::create([
                'collaboration_id' => $collaborationId,
                'user_id' => $userId,
                'type' => 'earning',
                'amount' => $amount,
                'currency' => 'FCFA',
                'status' => 'pending',
            ]);

            // Add to pending balance
            $balance->addPendingEarnings($amount);

            // Create notification
            Notification::create([
                'user_id' => $userId,
                'type' => 'earning_pending',
                'title' => 'Nouveaux gains',
                'message' => sprintf(
                    'Vous avez gagné %s FCFA. En attente de validation par l\'administrateur.',
                    number_format($amount)
                ),
                'data' => [
                    'payment_id' => $payment->id,
                    'amount' => $amount,
                ],
            ]);

            DB::commit();

            Log::info('Earnings added', [
                'user_id' => $userId,
                'amount' => $amount,
                'payment_id' => $payment->id
            ]);

            return $payment;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to add earnings', [
                'user_id' => $userId,
                'amount' => $amount,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Approve earnings (admin) - move from pending to available
     *
     * @param string $paymentId
     * @param string $adminId
     * @return UserBalance
     * @throws \Exception
     */
    public function approveEarnings(string $paymentId, string $adminId): UserBalance
    {
        try {
            DB::beginTransaction();

            $payment = Payment::findOrFail($paymentId);

            if ($payment->type !== 'earning') {
                throw new \Exception('Ce paiement n\'est pas un gain');
            }

            if ($payment->status !== 'pending') {
                throw new \Exception('Ce paiement n\'est plus en attente');
            }

            $balance = $this->getUserBalance($payment->user_id);

            // Move pending to available
            $success = $balance->movePendingToAvailable($payment->amount);

            if (!$success) {
                throw new \Exception('Solde pending insuffisant');
            }

            // Mark payment as completed
            $payment->markAsCompleted();
            $payment->processed_by = $adminId;
            $payment->save();

            // Notification
            Notification::create([
                'user_id' => $payment->user_id,
                'type' => 'earning_approved',
                'title' => 'Gains validés',
                'message' => sprintf(
                    '%s FCFA ont été ajoutés à votre solde disponible.',
                    number_format($payment->amount)
                ),
                'data' => [
                    'payment_id' => $payment->id,
                    'amount' => $payment->amount,
                ],
            ]);

            DB::commit();

            Log::info('Earnings approved', [
                'payment_id' => $paymentId,
                'admin_id' => $adminId
            ]);

            return $balance->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to approve earnings', [
                'payment_id' => $paymentId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * User requests withdrawal
     *
     * @param string $userId
     * @param int $amount Amount in FCFA
     * @param string $phone Mobile Money number
     * @return PaymentRequest
     * @throws \Exception
     */
    public function requestWithdrawal(string $userId, int $amount, string $phone, ?string $method = null): PaymentRequest
    {
        try {
            DB::beginTransaction();

            // Validate minimum amount
            if ($amount < self::MIN_WITHDRAWAL_AMOUNT) {
                throw new \Exception(sprintf(
                    'Le montant minimum de retrait est de %s FCFA',
                    number_format(self::MIN_WITHDRAWAL_AMOUNT)
                ));
            }

            $balance = $this->getUserBalance($userId);

            // Check available balance
            if ($balance->available_balance < $amount) {
                throw new \Exception('Solde insuffisant');
            }

            // Create payment request
            $request = PaymentRequest::create([
                'user_id' => $userId,
                'amount_requested' => $amount,
                'amount_available' => $balance->available_balance,
                'recipient_phone' => $phone,
                'status' => 'pending',
                'method' => $method ?? $this->detectPaymentMethod($phone),
            ]);

            // Reserve the amount (deduct from available)
            $balance->deductForWithdrawal($amount);

            DB::commit();

            Log::info('Withdrawal requested', [
                'user_id' => $userId,
                'amount' => $amount,
                'request_id' => $request->id
            ]);

            return $request;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to request withdrawal', [
                'user_id' => $userId,
                'amount' => $amount,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Admin processes withdrawal request
     *
     * @param string $requestId
     * @param string $adminId
     * @param bool $approved
     * @param string|null $reason Rejection reason if not approved
     * @return PaymentRequest
     * @throws \Exception
     */
    public function processWithdrawal(string $requestId, string $adminId, bool $approved, ?string $reason = null): PaymentRequest
    {
        try {
            DB::beginTransaction();

            $request = PaymentRequest::findOrFail($requestId);

            if ($request->status !== 'pending') {
                throw new \Exception('Cette demande a déjà été traitée');
            }

            $balance = $this->getUserBalance($request->user_id);

            if ($approved) {
                // Detect payment method
                $method = $this->detectPaymentMethod($request->recipient_phone);

                // Create payment
                $payment = Payment::create([
                    'user_id' => $request->user_id,
                    'type' => 'withdrawal',
                    'amount' => $request->amount_requested,
                    'currency' => 'FCFA',
                    'method' => $method,
                    'recipient_phone' => $request->recipient_phone,
                    'status' => 'processing',
                    'processed_by' => $adminId,
                    'processed_at' => now(),
                ]);

                // Call Mobile Money API (mock for now)
                $apiResult = $this->callMobileMoneyAPI($payment);

                if ($apiResult['success']) {
                    $payment->markAsCompleted($apiResult['transaction_id']);
                    $request->status = 'paid';
                    $request->payment_id = $payment->id;

                    // Notification
                    Notification::create([
                        'user_id' => $request->user_id,
                        'type' => 'withdrawal_completed',
                        'title' => 'Retrait effectué',
                        'message' => sprintf(
                            '%s FCFA ont été transférés vers %s',
                            number_format($payment->amount),
                            $payment->recipient_phone
                        ),
                        'data' => [
                            'payment_id' => $payment->id,
                            'amount' => $payment->amount,
                        ],
                    ]);
                } else {
                    // API failed - refund
                    $payment->markAsFailed($apiResult['error']);
                    $balance->refundRejectedWithdrawal($request->amount_requested);
                    $request->status = 'rejected';
                    $request->rejection_reason = 'Échec du transfert Mobile Money: ' . $apiResult['error'];
                }
            } else {
                // Rejected - refund
                $balance->refundRejectedWithdrawal($request->amount_requested);
                $request->status = 'rejected';
                $request->rejection_reason = $reason ?? 'Demande rejetée par l\'administrateur';

                // Notification
                Notification::create([
                    'user_id' => $request->user_id,
                    'type' => 'withdrawal_rejected',
                    'title' => 'Retrait refusé',
                    'message' => sprintf(
                        'Votre demande de retrait de %s FCFA a été refusée. Raison: %s',
                        number_format($request->amount_requested),
                        $request->rejection_reason
                    ),
                    'data' => [
                        'request_id' => $request->id,
                    ],
                ]);
            }

            $request->reviewed_by = $adminId;
            $request->reviewed_at = now();
            $request->save();

            DB::commit();

            Log::info('Withdrawal processed', [
                'request_id' => $requestId,
                'approved' => $approved,
                'admin_id' => $adminId
            ]);

            return $request->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to process withdrawal', [
                'request_id' => $requestId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Detect Mobile Money provider from phone number
     *
     * @param string $phone
     * @return string
     */
    private function detectPaymentMethod(string $phone): string
    {
        // Burkina Faso indicators
        // Orange: +226 07, +226 47, +226 57, +226 67, +226 77
        // Moov: +226 60, +226 61, +226 62, +226 63, +226 64, +226 65
        // Coris Money: +226 50, +226 51, +226 52, +226 53, +226 54, +226 55, +226 56
        // Wave: Generally same numbers but identified by user selection

        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);

        if (preg_match('/^226(07|47|57|67|77)/', $cleanPhone)) {
            return 'orange_money';
        } elseif (preg_match('/^2266[0-5]/', $cleanPhone)) {
            return 'moov_money';
        } elseif (preg_match('/^2265[0-6]/', $cleanPhone)) {
            return 'coris_money';
        }

        // Default to orange_money
        return 'orange_money';
    }

    /**
     * Call Mobile Money API (MOCK for MVP - to be implemented with real APIs)
     *
     * @param Payment $payment
     * @return array ['success' => bool, 'transaction_id' => string|null, 'error' => string|null]
     */
    private function callMobileMoneyAPI(Payment $payment): array
    {
        // Mock configurable via env to préparer l'intégration réelle
        $successRate = (int) env('MOCK_PAYOUT_SUCCESS_RATE', 90);
        $simulateDelayMs = (int) env('MOCK_PAYOUT_DELAY_MS', 0);

        Log::info('Mock Mobile Money API called', [
            'payment_id' => $payment->id,
            'method' => $payment->method,
            'amount' => $payment->amount,
            'phone' => $payment->recipient_phone,
            'success_rate' => $successRate,
            'delay_ms' => $simulateDelayMs,
        ]);

        if ($simulateDelayMs > 0) {
            usleep($simulateDelayMs * 1000);
        }

        $success = rand(1, 100) <= max(0, min(100, $successRate));

        if ($success) {
            return [
                'success' => true,
                'transaction_id' => 'MOCK_' . strtoupper(uniqid()),
                'error' => null,
            ];
        } else {
            return [
                'success' => false,
                'transaction_id' => null,
                'error' => 'Numéro invalide ou service temporairement indisponible',
            ];
        }
    }

    /**
     * Handle Mobile Money callback webhook (for future implementation)
     *
     * @param array $data
     * @return void
     */
    public function handleMobileMoneyCallback(array $data): void
    {
        // TODO: Implement webhook handling for real-time payment status updates
        Log::info('Mobile Money callback received', $data);
    }
}
