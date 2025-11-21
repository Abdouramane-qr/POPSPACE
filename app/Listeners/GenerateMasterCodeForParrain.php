<?php

namespace App\Listeners;

use App\Events\ParrainCreated;
use App\Models\InvitationCode;
use App\Mail\ParrainWelcomeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Génère automatiquement le code POPP unique du parrain et envoie l'email de bienvenue
 */
class GenerateMasterCodeForParrain
{
    /**
     * Handle the event.
     */
    public function handle(ParrainCreated $event): void
    {
        $parrain = $event->parrain;

        // Vérifier que le parrain n'a pas déjà un code master
        $existingCode = InvitationCode::where('parrain_id', $parrain->id)
            ->where('is_master_code', true)
            ->first();

        if ($existingCode) {
            // Si le code existe déjà, on ne fait rien
            return;
        }

        // Générer le code unique POPP + année + identifiant unique
        $year = date('Y');
        $uniqueId = strtoupper(Str::random(6)); // 6 caractères aléatoires
        $code = "POPP{$year}-{$uniqueId}";

        // S'assurer que le code n'existe pas déjà
        while (InvitationCode::where('code', $code)->exists()) {
            $uniqueId = strtoupper(Str::random(6));
            $code = "POPP{$year}-{$uniqueId}";
        }

        // Créer le code master (infini, pas d'expiration)
        $invitationCode = InvitationCode::create([
            'code' => $code,
            'parrain_id' => $parrain->id,
            'generated_by' => $parrain->id,
            'is_master_code' => true,
            'max_uses' => null,  // NULL = infini
            'current_uses' => 0,
            'expires_at' => null,  // NULL = pas d'expiration
            'status' => 'unused',
        ]);

        // Envoyer l'email de bienvenue avec le code
        Mail::to($parrain->email)->send(
            new ParrainWelcomeMail($parrain, $invitationCode, $event->temporaryPassword)
        );
    }
}
