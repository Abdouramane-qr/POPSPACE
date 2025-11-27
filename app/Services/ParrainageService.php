<?php

namespace App\Services;

use App\Models\User;
use App\Models\Parrainage;
use App\Models\Commission;
use App\Models\InvitationCode;
use App\Models\Payment;
use App\Events\FilleulRegistered;
use App\Events\CommissionCreated;
use App\Events\CommissionPaid;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * ParrainageService
 *
 * Handles all business logic related to the POP PARRAIN sponsorship system.
 */
class ParrainageService
{
    /**
     * The payment service instance.
     */
    protected PaymentService $paymentService;

    /**
     * Create a new service instance.
     */
    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Create a parrainage relationship when a filleul registers.
     *
     * @param string $filleulId User ID of the filleul
     * @param string $invitationCodeId Invitation code ID used
     * @param float $commissionRate Commission rate (default 10%)
     * @return Parrainage
     * @throws \Exception
     */
    public function createParrainage(
        string $filleulId,
        string $invitationCodeId,
        float $commissionRate = 10.00
    ): Parrainage {
        $code = InvitationCode::findOrFail($invitationCodeId);

        if (!$code->hasParrain()) {
            throw new \Exception('Code without parrain associated');
        }

        if (!$code->isValid()) {
            throw new \Exception('Invalid or expired invitation code');
        }

        // Check if filleul already has a parrain
        if (Parrainage::where('filleul_id', $filleulId)->exists()) {
            throw new \Exception('Filleul already has a parrain');
        }

        $parrainage = Parrainage::create([
            'parrain_id' => $code->parrain_id,
            'filleul_id' => $filleulId,
            'invitation_code_id' => $code->id,
            'commission_rate' => $commissionRate,
            'status' => 'active',
            'parrainee_at' => now(),
        ]);

        // Dispatch event → NotifyParrainNewFilleul listener
        event(new FilleulRegistered($parrainage));

        return $parrainage;
    }

    /**
     * Create a commission from a filleul's completed earning payment.
     *
     * @param Payment $payment The completed earning payment
     * @return Commission|null Returns null if no commission should be created
     */
    public function createCommission(Payment $payment): ?Commission
    {
        // Only process earnings, not withdrawals
        if ($payment->type !== 'earning' || $payment->status !== 'completed') {
            return null;
        }

        // Check if filleul has an active parrain
        $parrainage = Parrainage::where('filleul_id', $payment->user_id)
            ->where('status', 'active')
            ->first();

        if (!$parrainage) {
            return null; // No parrain = no commission
        }

        // Prevent duplicate commissions for the same payment
        if (Commission::where('payment_id', $payment->id)->exists()) {
            return null;
        }

        $commissionAmount = $parrainage->calculateCommission($payment->amount);

        $commission = Commission::create([
            'parrainage_id' => $parrainage->id,
            'payment_id' => $payment->id,
            'filleul_earnings' => $payment->amount,
            'commission_rate' => $parrainage->commission_rate,
            'commission_amount' => $commissionAmount,
            'status' => 'pending',
        ]);

        // Dispatch event → NotifyParrainCommissionEarned listener
        event(new CommissionCreated($commission));

        return $commission;
    }

    /**
     * Pay one or multiple commissions to parrains.
     *
     * @param array $commissionIds Commission IDs to pay
     * @param string $adminId Admin user ID who is processing the payment
     * @return array Results of payment attempts
     */
    public function payCommissions(array $commissionIds, string $adminId): array
    {
        $results = [];

        DB::transaction(function () use ($commissionIds, $adminId, &$results) {
            $commissions = Commission::whereIn('id', $commissionIds)
                ->where('status', 'pending')
                ->with('parrainage.parrain')
                ->get();

            foreach ($commissions as $commission) {
                try {
                    // Mark commission as paid
                    $commission->markAsPaid();

                    // Create payment entry for parrain
                    Payment::create([
                        'user_id' => $commission->parrainage->parrain_id,
                        'type' => 'earning',
                        'amount' => $commission->commission_amount,
                        'status' => 'completed',
                        'processed_by' => $adminId,
                        'processed_at' => now(),
                        'completed_at' => now(),
                    ]);

                    // Dispatch event → UpdateParrainBalance listener
                    event(new CommissionPaid($commission));

                    $results[] = [
                        'commission_id' => $commission->id,
                        'status' => 'success',
                        'amount' => $commission->commission_amount,
                    ];
                } catch (\Exception $e) {
                    $results[] = [
                        'commission_id' => $commission->id,
                        'status' => 'error',
                        'message' => $e->getMessage(),
                    ];
                }
            }
        });

        return $results;
    }

    /**
     * Generate a POPP invitation code for a parrain.
     *
     * @param string $parrainId Parrain user ID
     * @param int $maxUses Maximum number of times the code can be used
     * @param int $expiresInDays Number of days until expiration
     * @return InvitationCode
     */
    public function generateCodeForParrain(
        string $parrainId,
        ?int $maxUses = 1,
        ?int $expiresInDays = 30,
        bool $isMasterCode = false
    ): InvitationCode {
        // Verify user is a parrain
        $parrain = User::findOrFail($parrainId);
        if (!$parrain->isParrain()) {
            throw new \Exception('User is not a POP PARRAIN');
        }

        if ($isMasterCode) {
            $existingMaster = InvitationCode::where('parrain_id', $parrainId)
                ->where('is_master_code', true)
                ->first();

            if ($existingMaster) {
                return $existingMaster;
            }
        }

        // Generate unique code: POPP2025-ABCD12
        $code = 'POPP' . now()->format('Y') . '-' . Str::upper(Str::random(6));

        return InvitationCode::create([
            'code' => $code,
            'status' => 'unused',
            'parrain_id' => $parrainId,
            'generated_by' => $parrainId,
            'expires_at' => $isMasterCode || $expiresInDays === null ? null : now()->addDays($expiresInDays),
            'max_uses' => $isMasterCode ? null : $maxUses,
            'current_uses' => 0,
            'is_master_code' => $isMasterCode,
        ]);
    }

    /**
     * Get dashboard stats for a parrain.
     *
     * @param string $parrainId Parrain user ID
     * @return array
     * @throws \Exception
     */
    public function getParrainDashboard(string $parrainId): array
    {
        $parrain = User::findOrFail($parrainId);

        if (!$parrain->isParrain()) {
            throw new \Exception('User is not a POP PARRAIN');
        }

        return $parrain->getParrainStats();
    }

    /**
     * Pay all pending commissions in batch (for CRON job).
     *
     * @return array Results of batch payment
     */
    public function payPendingCommissionsBatch(): array
    {
        // Get all pending commissions for active parrainages
        $pendingCommissions = Commission::pending()
            ->with('parrainage')
            ->whereHas('parrainage', function ($query) {
                $query->where('status', 'active');
            })
            ->pluck('id')
            ->toArray();

        if (empty($pendingCommissions)) {
            return [
                'message' => 'No pending commissions to process',
                'count' => 0,
            ];
        }

        // Use a system admin to process
        $systemAdmin = User::whereHas('roles', function ($query) {
            $query->where('role', 'admin');
        })->first();

        if (!$systemAdmin) {
            throw new \Exception('No system admin found to process commissions');
        }

        $results = $this->payCommissions($pendingCommissions, $systemAdmin->id);

        return [
            'message' => 'Batch payment completed',
            'total' => count($pendingCommissions),
            'results' => $results,
        ];
    }

    /**
     * Deactivate a parrainage relationship.
     *
     * @param string $parrainageId Parrainage ID
     * @param string $reason Optional reason for deactivation
     * @return Parrainage
     */
    public function deactivateParrainage(string $parrainageId, ?string $reason = null): Parrainage
    {
        $parrainage = Parrainage::findOrFail($parrainageId);
        $parrainage->deactivate();

        return $parrainage;
    }

    /**
     * Suspend a parrainage relationship.
     *
     * @param string $parrainageId Parrainage ID
     * @param string $reason Optional reason for suspension
     * @return Parrainage
     */
    public function suspendParrainage(string $parrainageId, ?string $reason = null): Parrainage
    {
        $parrainage = Parrainage::findOrFail($parrainageId);
        $parrainage->suspend();

        return $parrainage;
    }

    /**
     * Reactivate a parrainage relationship.
     *
     * @param string $parrainageId Parrainage ID
     * @return Parrainage
     */
    public function reactivateParrainage(string $parrainageId): Parrainage
    {
        $parrainage = Parrainage::findOrFail($parrainageId);
        $parrainage->reactivate();

        return $parrainage;
    }

    /**
     * Get detailed stats for a specific filleul under a parrain.
     *
     * @param string $parrainId Parrain user ID
     * @param string $filleulId Filleul user ID
     * @return array
     */
    public function getFilleulDetails(string $parrainId, string $filleulId): array
    {
        $parrainage = Parrainage::where('parrain_id', $parrainId)
            ->where('filleul_id', $filleulId)
            ->with(['filleul.profile', 'filleul.socialAccounts'])
            ->firstOrFail();

        $commissions = Commission::where('parrainage_id', $parrainage->id)
            ->with('payment')
            ->get();

        return [
            'parrainage' => $parrainage,
            'filleul' => $parrainage->filleul,
            'commissions' => [
                'total' => $commissions->sum('commission_amount'),
                'pending' => $commissions->where('status', 'pending')->sum('commission_amount'),
                'paid' => $commissions->where('status', 'paid')->sum('commission_amount'),
                'count' => $commissions->count(),
                'list' => $commissions,
            ],
        ];
    }
}
