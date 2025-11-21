<?php

namespace App\Jobs;

use App\Models\Payment;
use App\Services\ParrainageService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * ProcessCommissionJob
 *
 * Processes commission creation for a filleul's completed earning payment.
 * Runs asynchronously to avoid blocking the main request.
 */
class ProcessCommissionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The payment to process.
     */
    public Payment $payment;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     */
    public int $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
    }

    /**
     * Execute the job.
     */
    public function handle(ParrainageService $parrainageService): void
    {
        try {
            $parrainageService->createCommission($this->payment);
        } catch (\Exception $e) {
            // Log error but don't fail the job
            \Log::error('Failed to process commission for payment ' . $this->payment->id, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Re-throw to trigger retry
            throw $e;
        }
    }
}
