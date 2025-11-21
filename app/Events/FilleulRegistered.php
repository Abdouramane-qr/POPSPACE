<?php

namespace App\Events;

use App\Models\Parrainage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * FilleulRegistered Event
 *
 * Dispatched when a new filleul (sponsored influencer) registers
 * using a parrain's invitation code.
 */
class FilleulRegistered
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * The parrainage relationship created.
     */
    public Parrainage $parrainage;

    /**
     * Create a new event instance.
     */
    public function __construct(Parrainage $parrainage)
    {
        $this->parrainage = $parrainage;
    }
}
