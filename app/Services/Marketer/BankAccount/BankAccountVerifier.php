<?php

namespace App\Services\Marketer\BankAccount;

use App\Exceptions\BankAccountException;
use App\Services\Paystack\PaystackBankApi;

// Confirms with Paystack that a bank account exists and who owns it
final class BankAccountVerifier
{
    public function __construct(
        private readonly BankDirectory $banks,
        private readonly PaystackBankApi $api,
    ) {}

    public function verify(string $accountNumber, string $bankCode): VerifiedBankAccount
    {
        $bankName = $this->banks->nameFor($bankCode) ?? throw BankAccountException::unknownBank();

        return new VerifiedBankAccount(
            $bankName,
            $bankCode,
            $accountNumber,
            $this->api->resolveAccountName($accountNumber, $bankCode),
        );
    }
}
