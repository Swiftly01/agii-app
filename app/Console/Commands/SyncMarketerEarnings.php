<?php

namespace App\Console\Commands;

use App\Models\Marketer;
use App\Services\Marketer\Payouts\MarketerEarningsSync;
use Illuminate\Console\Command;

class SyncMarketerEarnings extends Command
{
    protected $signature = 'marketers:sync-earnings {--apply : Save the corrected balances}';

    protected $description = 'Compare marketer balances with their commission records and optionally fix them';

    public function handle(MarketerEarningsSync $earnings): int
    {
        $wrong = [];

        foreach (Marketer::with('user')->lazyById() as $marketer) {
            $expected = $earnings->expected($marketer);
            $current = [
                'total_earnings' => (float) $marketer->total_earnings,
                'pending_earnings' => (float) $marketer->pending_earnings,
                'paid_earnings' => (float) $marketer->paid_earnings,
            ];

            if ($current == $expected) {
                continue;
            }

            $wrong[] = [$marketer->user?->full_name, implode(' / ', $current), implode(' / ', $expected)];

            if ($this->option('apply')) {
                $earnings->sync($marketer);
            }
        }

        $this->table(['Marketer', 'Saved (total / pending / paid)', 'Correct (total / pending / paid)'], $wrong);
        $this->info($this->option('apply') ? 'Balances corrected.' : 'Nothing was changed, run again with --apply to fix.');

        return self::SUCCESS;
    }
}
