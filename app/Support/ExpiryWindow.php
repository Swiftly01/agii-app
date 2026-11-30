<?php

namespace App\Support;

use Carbon\CarbonInterface;

// One definition of "expiring soon" shared by the spotlight and boost lists
final class ExpiryWindow
{
    // Moment after which a running placement no longer counts as expiring soon
    public static function soonCutoff(): CarbonInterface
    {
        return now()->addDays((int) config('admin_revenue.expiring_soon_days'));
    }

    public static function endsSoon(CarbonInterface $expiresAt): bool
    {
        return $expiresAt->lte(self::soonCutoff());
    }
}
