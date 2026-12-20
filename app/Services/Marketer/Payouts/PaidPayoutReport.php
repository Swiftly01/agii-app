<?php

namespace App\Services\Marketer\Payouts;

use App\Models\CommissionTransaction;
use Illuminate\Support\Collection;

// Read-only list of commissions that have already been paid out
final class PaidPayoutReport
{
    public function build(PaidPayoutFilters $filters): array
    {
        $sections = $this->commissions($filters)
            ->groupBy('marketer_id')
            ->map(fn (Collection $rows) => [
                'marketer' => $rows->first()->marketer,
                'lines' => $rows->map(fn (CommissionTransaction $row) => $this->line($row))->values(),
                ...$this->totals($rows),
            ])
            ->sortByDesc('commission')
            ->values();

        return [
            'sections' => $sections,
            'totals' => [
                'count' => $sections->sum('count'),
                'commission' => (float) $sections->sum('commission'),
            ],
        ];
    }

    private function commissions(PaidPayoutFilters $filters): Collection
    {
        return CommissionTransaction::query()
            ->with(['vendor:id,first_name,last_name,business_name', 'marketer.user:id,first_name,last_name,email,phone'])
            ->paid()
            ->when($filters->marketer, fn ($query) => $query->where('marketer_id', $filters->marketer->id))
            ->when($filters->period, fn ($query) => $query->whereBetween('created_at', $filters->period->bounds()))
            ->when($filters->paidFromBound(), fn ($query, $from) => $query->where('paid_at', '>=', $from))
            ->when($filters->paidToBound(), fn ($query, $to) => $query->where('paid_at', '<=', $to))
            ->orderBy('paid_at')
            ->get();
    }

    // One display row per paid commission
    private function line(CommissionTransaction $row): array
    {
        return [
            'paid_at' => $row->paid_at?->setTimezone(config('marketer.payout_timezone', 'Africa/Lagos')),
            'month' => PayoutPeriod::containing($row->created_at)->label(),
            'vendor' => $row->vendor?->business_name ?: $row->vendor?->full_name,
            'base' => (float) $row->amount,
            'rate' => (float) $row->commission_rate,
            'commission' => (float) $row->commission_amount,
            'reference' => $row->payment_reference,
        ];
    }

    private function totals(Collection $rows): array
    {
        return [
            'count' => $rows->count(),
            'commission' => (float) $rows->sum('commission_amount'),
        ];
    }
}
