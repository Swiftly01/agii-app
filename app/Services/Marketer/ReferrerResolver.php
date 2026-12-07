<?php

namespace App\Services\Marketer;

use App\Models\Marketer;
use App\Models\User;

// Turns the referral code typed at sign-up into the user who gets credited, marketers first and then any member
final class ReferrerResolver
{
    // Returns the referrer's user id, or null when the code is empty or matches nobody
    public function resolve(?string $code): ?int
    {
        $code = trim((string) $code);

        if ($code === '') {
            return null;
        }

        // A marketer's code lives on the marketer profile, an active one earns commission on this sign-up
        $marketer = Marketer::findByReferralCode($code);

        if ($marketer) {
            return $marketer->user_id;
        }

        return User::where('referral_code', $code)->value('id');
    }
}
