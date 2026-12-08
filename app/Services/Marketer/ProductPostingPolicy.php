<?php

namespace App\Services\Marketer;

use App\Models\Marketer;
use App\Models\User;

class ProductPostingPolicy
{
    public function isMarketerVendor(User $vendor): bool
    {
        return $vendor->referred_by !== null
            && Marketer::where('user_id', $vendor->referred_by)->exists();
    }

    // The rule set in SUBSCRIPTION_REQUIRED_FOR, a blank or misspelt value falls back to marketer_vendors so the rule never switches off by accident
    public function mode(): string
    {
        $mode = config('subscription.required_for');

        return in_array($mode, ['marketer_vendors', 'all_vendors', 'none'], true) ? $mode : 'marketer_vendors';
    }

    // Whether the subscription rule covers this vendor, decided by SUBSCRIPTION_REQUIRED_FOR
    public function requiresSubscription(User $vendor): bool
    {
        return match ($this->mode()) {
            'all_vendors' => true,
            'marketer_vendors' => $this->isMarketerVendor($vendor),
            'none' => false,
        };
    }

    public function canPostFor(User $vendor): bool
    {
        return ! $this->requiresSubscription($vendor) || $vendor->hasActiveSubscription();
    }

    public function deniedMessage(User $vendor): string
    {
        return 'This vendor needs an active subscription before products can be posted.';
    }
}
