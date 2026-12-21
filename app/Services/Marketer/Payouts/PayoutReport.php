<?php

namespace App\Services\Marketer\Payouts;

use App\Models\CommissionTransaction;
use App\Models\Marketer;
use Illuminate\Support\Collection;

// Read-only commission totals by marketer, month and vendor
final class PayoutReport
{
    // Pass no marketer for everyone, and no period for every month
    public function build(?Marketer $marketer = null, ?PayoutPeriod $period = null): array
    {
        $commissions = $this->commissions($marketer, $period);

        return [
            'sections' => $this->sections($commissions),
            'months' => $this->months($commissions),
            'totals' => $this->totals($commissions),
        ];
    }

    // Cancelled commissions are never payable so they are left out
    private function commissions(?Marketer $marketer, ?PayoutPeriod $period): Collection
    {
        return CommissionTransaction::query()
            ->with(['vendor:id,first_name,last_name,business_name', 'marketer.user:id,first_name,last_name,email,phone', 'marketer.bankAccount'])
            ->where('status', '!=', CommissionTransaction::STATUS_CANCELLED)
            ->when($marketer, fn ($query) => $query->where('marketer_id', $marketer->id))
            ->when($period, fn ($query) => $query->whereBetween('created_at', $period->bounds()))
            ->latest()
            ->get();
    }

    // One section per marketer, highest amount to pay first
    private function sections(Collection $commissions): Collection
    {
        return $commissions->groupBy('marketer_id')
            ->map(fn (Collection $rows) => [
                'marketer' => $rows->first()->marketer,
                'lines' => $this->vendorLines($rows),
                ...$this->totals($rows),
            ])
            ->sortByDesc('to_pay')
            ->values();
    }

    // One line per vendor per month
    private function vendorLines(Collection $commissions): Collection
    {
        return $commissions
            ->groupBy(fn ($row) => $this->monthKey($row) . '|' . $row->vendor_id)
            ->map(fn (Collection $rows) => [
                'month' => PayoutPeriod::containing($rows->first()->created_at)->label(),
                'vendor' => $rows->first()->vendor,
                'payments' => $rows->count(),
                'references' => $rows->where('status', CommissionTransaction::STATUS_PAID)->pluck('payment_reference')->filter()->unique()->implode(', '),
                ...$this->totals($rows),
            ])
            ->values();
    }

    // Platform totals for each month, newest first
    private function months(Collection $commissions): Collection
    {
        return $commissions
            ->groupBy(fn ($row) => $this->monthKey($row))
            ->sortKeysDesc()
            ->map(fn (Collection $rows, string $key) => [
                'key' => $key,
                'label' => PayoutPeriod::fromKey($key)->label(),
                'vendors' => $rows->pluck('vendor_id')->unique()->count(),
                'references' => $rows->where('status', CommissionTransaction::STATUS_PAID)->pluck('payment_reference')->filter()->unique()->implode(', '),
                ...$this->totals($rows),
            ])
            ->values();
    }

    private function totals(Collection $commissions): array
    {
        return [
            'total' => (float) $commissions->sum('commission_amount'),
            'paid' => (float) $commissions->where('status', CommissionTransaction::STATUS_PAID)->sum('commission_amount'),
            'to_pay' => (float) $commissions->where('status', CommissionTransaction::STATUS_PENDING)->sum('commission_amount'),
        ];
    }

    private function monthKey(CommissionTransaction $commission): string
    {
        return PayoutPeriod::containing($commission->created_at)->key();
    }
}
