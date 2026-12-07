<?php

namespace App\Services\Payments\Reset\Steps;

use App\Models\Marketer;
use Illuminate\Database\Eloquent\Builder;

// Zeroes the earnings balances of marketers, the marketer accounts themselves stay
final class MarketerEarningsStep extends ModelResetStep
{
    public function label(): string
    {
        return 'Marketer earnings balances';
    }

    // Only marketers with a balance, so the count shows who actually changes
    protected function query(): Builder
    {
        return Marketer::query()->where(fn (Builder $marketer) => $marketer
            ->where('total_earnings', '>', 0)
            ->orWhere('pending_earnings', '>', 0)
            ->orWhere('paid_earnings', '>', 0));
    }

    // Goes through the base query so updated_at is not touched
    protected function apply(Builder $query): int
    {
        return $query->toBase()->update([
            'total_earnings' => 0,
            'pending_earnings' => 0,
            'paid_earnings' => 0,
        ]);
    }
}
