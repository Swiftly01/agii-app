<?php

namespace App\Exceptions;

use RuntimeException;

// A marketer that cannot be deleted, with a message safe to show the admin
class MarketerDeletionException extends RuntimeException
{
    public static function hasCommissions(int $count): self
    {
        return new self("This marketer has {$count} commission record(s) and cannot be deleted because payout history must be kept. You can reject the marketer to switch them off instead.");
    }

    public static function isYourself(): self
    {
        return new self('You cannot delete your own account.');
    }
}
