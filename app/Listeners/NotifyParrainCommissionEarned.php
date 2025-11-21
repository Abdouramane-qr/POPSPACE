<?php

namespace App\Listeners;

use App\Events\CommissionCreated;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

/**
 * NotifyParrainCommissionEarned Listener
 *
 * Notifies the parrain when they earn a new commission.
 */
class NotifyParrainCommissionEarned implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(CommissionCreated $event): void
    {
        $commission = $event->commission;
        $parrainage = $commission->parrainage;

        Notification::create([
            'user_id' => $parrainage->parrain_id,
            'title' => '💰 Nouvelle commission',
            'message' => sprintf(
                'Vous avez gagné %d FCFA de commission sur les gains de votre filleul %s',
                $commission->commission_amount,
                $parrainage->filleul->pseudonyme
            ),
            'type' => 'commission_earned',
        ]);
    }
}
