<?php

namespace App\Services\Payments\Reset\Steps;

use App\Models\HeroSpotlight;
use Illuminate\Database\Eloquent\Builder;

// Homepage hero slots that were paid for with the test key
final class HeroSpotlightsStep extends ModelResetStep
{
    public function label(): string
    {
        return 'Hero spotlight slots';
    }

    protected function query(): Builder
    {
        return HeroSpotlight::query();
    }
}
