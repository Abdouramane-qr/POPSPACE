<?php

namespace App\Events;

use App\Models\Commission;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * CommissionCreated Event
 *
 * Dispatched when a new commission is created for a parrain.
 */
class CommissionCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * The created commission.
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
