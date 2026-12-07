<?php

namespace App\Services\Payments\Reset\Steps;

use App\Models\HeroSpotlightPayment;
use Illuminate\Database\Eloquent\Builder;

// Hero spotlight charges made with the test key
final class SpotlightPaymentsStep extends ModelResetStep
{
    public function label(): string
    {
        return 'Hero spotlight payments';
    }

    protected function query(): Builder
    {
        return HeroSpotlightPayment::query();
    }
}
