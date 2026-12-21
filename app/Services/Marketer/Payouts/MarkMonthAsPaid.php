<?php

namespace App\Services\Marketer\Payouts;

use App\Exceptions\PayoutException;
use App\Models\CommissionTransaction;
use App\Models\Marketer;
use Illuminate\Support\Facades\DB;

// Marks one marketer's pending commissions for one month as paid
final class MarkMonthAsPaid
{
    public function __construct(private readonly MarketerEarningsSync $earnings) {}

    // Returns the amount marked as paid
    public function handle(Marketer $marketer, PayoutPeriod $period, float $expectedAmount, ?string $reference): float
    {
        return DB::transaction(function () use ($marketer, $period, $expectedAmount, $reference) {
            // Locking the marketer stops two admins paying the same month at once
            $marketer = Marketer::whereKey($marketer->id)->lockForUpdate()->firstOrFail();

            $pending = $marketer->commissionTransactions()
                ->pending()
                ->whereBetween('created_at', $period->bounds())
                ->lockForUpdate()
                ->get(['id', 'commission_amount']);

            if ($pending->isEmpty()) {
                throw PayoutException::nothingToPay($period);
            }

            $amount = round((float) $pending->sum('commission_amount'), 2);

            // The admin must confirm the same figure that is about to be saved
            if ($this->toKobo($amount) !== $this->toKobo($expectedAmount)) {
                throw PayoutException::amountChanged($amount);
            }

            CommissionTransaction::whereKey($pending->modelKeys())->update([
                'status' => CommissionTransaction::STATUS_PAID,
                'paid_at' => now(),
                'payment_reference' => $reference,
            ]);

            $this->earnings->sync($marketer);

            return $amount;
        });
    }

    // Compare money as whole numbers to avoid float rounding errors
    private function toKobo(float $amount): int
    {
        return (int) round($amount * 100);
    }
}
