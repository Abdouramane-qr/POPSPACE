<?php

namespace App\Events;

use App\Models\Commission;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * CommissionPaid Event
 *
 * Dispatched when a commission is paid to a parrain.
 * Used to update the parrain's balance.
 */
class CommissionPaid
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * The paid commission.
     */
    public Commission $commission;

    /**
     * Create a new event instance.
     */
    public function __construct(Commission $commission)
    {
        $this->commission = $commission;
    }
}
