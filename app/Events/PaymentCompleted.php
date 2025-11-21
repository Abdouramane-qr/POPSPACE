<?php

namespace App\Events;

use App\Models\Payment;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * PaymentCompleted Event
 *
 * Dispatched when a payment is marked as completed.
 * Used to trigger commission calculations if the payment is an earning from a filleul.
 */
class PaymentCompleted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * The completed payment.
     */
    public Payment $payment;

    /**
     * Create a new event instance.
     */
    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
    }
}
