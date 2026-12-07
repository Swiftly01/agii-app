<?php

namespace App\Services\Payments;

// How an admin reverify ended, the message is shown straight to the admin
final readonly class ReverifyResult
{
    public function __construct(
        public bool $succeeded,
        public string $message,
    ) {}
}
