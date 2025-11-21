<?php

namespace App\Listeners;

use App\Events\CommissionPaid;
use App\Services\PaymentService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

/**
 * UpdateParrainBalance Listener
 *
 * Updates the parrain's balance when a commission is paid.
 */
class UpdateParrainBalance implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * The payment service instance.
     */
    protected PaymentService $paymentService;

    /**
     * Create the event listener.
     */
    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Handle the event.
     */
    public function handle(CommissionPaid $event): void
    {
        $commission = $event->commission;
        $parrainId = $commission->parrainage->parrain_id;

        // Get or create parrain balance
        $balance = $this->paymentService->getUserBalance($parrainId);

        // Add commission to parrain's balance
        $balance->increment('available_balance', $commission->commission_amount);
        $balance->increment('total_earned', $commission->commission_amount);
    }
}
