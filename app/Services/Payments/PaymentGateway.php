<?php

namespace App\Services\Payments;

use App\Models\User;

interface PaymentGateway
{
    /**
     * Process a withdrawal for a user.
     *
     * @param User $user
     * @param int $amount Amount in FCFA
     * @param string $phone Recipient phone number
     * @param string $method Payment method key
     */
    public function processWithdrawal(User $user, int $amount, string $phone, string $method): PaymentResponse;
}
