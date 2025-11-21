<?php

namespace App\Listeners;

use App\Events\FilleulRegistered;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

/**
 * NotifyParrainNewFilleul Listener
 *
 * Notifies the parrain when a new filleul joins their network.
 */
class NotifyParrainNewFilleul implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(FilleulRegistered $event): void
    {
        $parrainage = $event->parrainage;

        Notification::create([
            'user_id' => $parrainage->parrain_id,
            'title' => '🎉 Nouveau filleul !',
            'message' => sprintf(
                'Un nouvel influenceur (%s) a rejoint votre réseau avec votre code %s',
                $parrainage->filleul->pseudonyme,
                $parrainage->invitationCode->code
            ),
            'type' => 'new_filleul',
        ]);
    }
}
