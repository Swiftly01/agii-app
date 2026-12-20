<?php

namespace App\Services\Marketer\Payouts;

use App\Models\Marketer;
use Carbon\CarbonImmutable;

// Filters of the paid payments report, every one is optional
final class PaidPayoutFilters
{
    public function __construct(
        public readonly ?Marketer $marketer = null,
        public readonly ?PayoutPeriod $period = null,
        public readonly ?string $paidFrom = null,
        public readonly ?string $paidTo = null,
    ) {}

    // Start of the first day the payment was made, in the database timezone
    public function paidFromBound(): ?CarbonImmutable
    {
        return $this->paidFrom ? $this->dayBound($this->paidFrom)->startOfDay()->setTimezone(config('app.timezone')) : null;
    }

    // End of the last day the payment was made, in the database timezone
    public function paidToBound(): ?CarbonImmutable
    {
        return $this->paidTo ? $this->dayBound($this->paidTo)->endOfDay()->setTimezone(config('app.timezone')) : null;
    }

    // Short sentence describing the active filters for the PDF header
    public function summary(): string
    {
        return collect([
            $this->marketer ? 'Marketer: ' . $this->marketer->user?->full_name : null,
            $this->period ? 'Commission month: ' . $this->period->label() : null,
            $this->paidFrom ? 'Paid from: ' . $this->paidFrom : null,
            $this->paidTo ? 'Paid to: ' . $this->paidTo : null,
        ])->filter()->implode(' · ') ?: 'All paid payments';
    }

    private function dayBound(string $date): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat('!Y-m-d', $date, config('marketer.payout_timezone', 'Africa/Lagos'));
    }
}
