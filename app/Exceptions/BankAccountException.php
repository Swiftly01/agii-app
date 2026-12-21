<?php

namespace App\Exceptions;

use RuntimeException;

// A bank account that cannot be verified, with a message safe to show the marketer
class BankAccountException extends RuntimeException
{
    public static function unknownBank(): self
    {
        return new self('Choose a bank from the list.');
    }

    public static function notFound(): self
    {
        return new self('We could not find an account with these details. Check the bank and account number.');
    }

    public static function unavailable(): self
    {
        return new self('Bank verification is unavailable right now. Please try again shortly.');
    }
}
