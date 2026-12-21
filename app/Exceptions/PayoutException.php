<?php

namespace App\Exceptions;

use App\Services\Marketer\Payouts\PayoutPeriod;
use RuntimeException;

// A payout that cannot be recorded, with a message safe to show the admin
class PayoutException extends RuntimeException
{
    public static function nothingToPay(PayoutPeriod $period): self
    {
        return new self("There is nothing left to pay for {$period->label()}.");
    }

    public static function amountChanged(float $amount): self
    {
        return new self('The amount to pay is now ₦' . number_format($amount, 2) . '. Check it and confirm again.');
    }
}
