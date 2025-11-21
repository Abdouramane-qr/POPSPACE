<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Event déclenché quand un nouveau POP PARRAIN est créé
 * Permet d'automatiser la génération du code unique et l'envoi de l'email
 */
class ParrainCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Le nouveau POP PARRAIN
     */
    public User $parrain;

    /**
     * Mot de passe temporaire (si généré)
     */
    public ?string $temporaryPassword;

    /**
     * Create a new event instance.
     */
    public function __construct(User $parrain, ?string $temporaryPassword = null)
    {
        $this->parrain = $parrain;
        $this->temporaryPassword = $temporaryPassword;
    }
}
