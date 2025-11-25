<?php

namespace App\Services\Payments;

use App\Models\User;
use Illuminate\Support\Str;

/**
 * Stub gateway for BCEAO/PiSpi (à brancher avec l'API réelle).
 */
class BceaoPispiGateway implements PaymentGateway
{
    public function processWithdrawal(User $user, int $amount, string $phone, string $method): PaymentResponse
    {
        // TODO: remplacer par l'appel API réel (auth, init transaction, status)
        // Ici on retourne un succès simulé avec un transaction_id généré.
        $transactionId = 'PISPI-' . Str::upper(Str::random(10));

        return PaymentResponse::success($transactionId, 'Paiement simulé (stub)');
    }
}
