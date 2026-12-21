<?php

namespace App\Services\Marketer\BankAccount;

use App\Models\Marketer;
use App\Models\MarketerBankAccount;

// Verifies the account with Paystack, then saves it as the marketer's only account
final class SaveBankAccount
{
    public function __construct(private readonly BankAccountVerifier $verifier) {}

    public function handle(Marketer $marketer, string $accountNumber, string $bankCode): MarketerBankAccount
    {
        // The saved name always comes from Paystack, never from the form
        $verified = $this->verifier->verify($accountNumber, $bankCode);

        return MarketerBankAccount::updateOrCreate(
            ['marketer_id' => $marketer->id],
            [
                'bank_name' => $verified->bankName,
                'bank_code' => $verified->bankCode,
                'account_number' => $verified->accountNumber,
                'account_name' => $verified->accountName,
                'verified_at' => now(),
            ],
        );
    }
}
