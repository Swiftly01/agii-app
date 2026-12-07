<?php

namespace App\Services\Payments\Reset\Steps;

use App\Models\VendorSubscription;
use Illuminate\Database\Eloquent\Builder;

// Vendor subscription payments, vendors subscribe again on the live key
final class VendorSubscriptionsStep extends ModelResetStep
{
    public function label(): string
    {
        return 'Vendor subscriptions';
    }

    protected function query(): Builder
    {
        return VendorSubscription::query();
    }
}
