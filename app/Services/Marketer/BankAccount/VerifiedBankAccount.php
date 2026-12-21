<?php

namespace App\Services\Marketer\BankAccount;

// A bank account Paystack has confirmed exists
final class VerifiedBankAccount
{
    public function __construct(
        public readonly string $bankName,
        public readonly string $bankCode,
        public readonly string $accountNumber,
        public readonly string $accountName,
    ) {}
}
