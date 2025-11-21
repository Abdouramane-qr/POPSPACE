<?php

namespace App\Listeners;

use App\Events\PaymentCompleted;
use App\Jobs\ProcessCommissionJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

/**
 * CreateCommissionForParrain Listener
 *
 * Listens to PaymentCompleted events and dispatches a job to create
 * a commission for the parrain if the payment is an earning from a filleul.
 */
class CreateCommissionForParrain implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(PaymentCompleted $event): void
    {
        // Only process earnings (not withdrawals)
        if ($event->payment->type !== 'earning') {
            return;
        }

        // Only process completed payments
        if ($event->payment->status !== 'completed') {
            return;
        }

        // Dispatch job to process commission asynchronously
        ProcessCommissionJob::dispatch($event->payment);
    }
}
