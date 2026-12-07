<?php

namespace App\Services\Payments\Reset\Steps;

use App\Models\BoostSubscription;
use Illuminate\Database\Eloquent\Builder;

// Product boost payments made with the test key
final class BoostSubscriptionsStep extends ModelResetStep
{
    public function label(): string
    {
        return 'Boost payments';
    }

    protected function query(): Builder
    {
        return BoostSubscription::query();
    }
}
