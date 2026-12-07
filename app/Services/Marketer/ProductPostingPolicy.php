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

    // Whether the subscription rule covers this vendor, decided by SUBSCRIPTION_REQUIRED_FOR
    public function requiresSubscription(User $vendor): bool
    {
        return match (config('subscription.required_for')) {
            'all_vendors' => true,
            'marketer_vendors' => $this->isMarketerVendor($vendor),
            default => false,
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
