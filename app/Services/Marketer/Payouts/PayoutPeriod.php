<?php

namespace App\Services\Marketer\Payouts;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

// One calendar month in the payout timezone
final class PayoutPeriod
{
    private function __construct(private readonly CarbonImmutable $month) {}

    // Builds a period from a "2026-11" style value
    public static function fromKey(string $key): self
    {
        return new self(CarbonImmutable::createFromFormat('!Y-m', $key, self::timezone()));
    }

    // Finds the period a stored timestamp belongs to
    public static function containing(CarbonInterface $date): self
    {
        return self::fromKey(CarbonImmutable::instance($date)->setTimezone(self::timezone())->format('Y-m'));
    }

    public function key(): string
    {
        return $this->month->format('Y-m');
    }

    public function label(): string
    {
        return $this->month->format('F Y');
    }

    // Start and end of the month, converted to the timezone the database stores
    public function bounds(): array
    {
        return [
            $this->month->startOfMonth()->setTimezone(config('app.timezone')),
            $this->month->endOfMonth()->setTimezone(config('app.timezone')),
        ];
    }

    private static function timezone(): string
    {
        return config('marketer.payout_timezone', 'Africa/Lagos');
    }
}
