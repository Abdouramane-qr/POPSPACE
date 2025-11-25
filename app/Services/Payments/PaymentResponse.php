<?php

namespace App\Services\Payments;

class PaymentResponse
{
    public function __construct(
        public bool $success,
        public ?string $transactionId = null,
        public ?string $message = null,
    ) {}

    public static function success(string $transactionId, ?string $message = null): self
    {
        return new self(true, $transactionId, $message);
    }

    public static function failure(string $message): self
    {
        return new self(false, null, $message);
    }
}
