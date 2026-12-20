<?php

namespace App\Services\Marketer\Payouts;

use App\Models\CommissionTransaction;
use App\Models\Marketer;

// Keeps marketer balances equal to their commission records
final class MarketerEarningsSync
{
    // What the balances should be according to the commission records
    public function expected(Marketer $marketer): array
    {
        $sums = $marketer->commissionTransactions()
            ->selectRaw('status, SUM(commission_amount) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $pending = (float) ($sums[CommissionTransaction::STATUS_PENDING] ?? 0);
        $paid = (float) ($sums[CommissionTransaction::STATUS_PAID] ?? 0);

        return [
            'total_earnings' => round($pending + $paid, 2),
            'pending_earnings' => round($pending, 2),
            'paid_earnings' => round($paid, 2),
        ];
    }

    public function sync(Marketer $marketer): void
    {
        $marketer->update($this->expected($marketer));
    }
}
