<?php

namespace App\Services\Reports;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

// Builds one month of vendor activity: sign-ups, products posted and subscriptions paid
class VendorMonthlyReport
{
    public function rows(CarbonImmutable $month): Collection
    {
        $range = [$month->startOfMonth(), $month->endOfMonth()];
        $posted = fn ($query) => $query->whereBetween('created_at', $range);
        // starts_at is only set once a payment is confirmed
        $paid = fn ($query) => $query->whereBetween('starts_at', $range);

        // Vendors with no activity that month are left out to keep the PDF small
        return User::where('user_type', 'vendor')
            ->where(fn ($query) => $query
                ->whereBetween('created_at', $range)
                ->orWhereHas('products', $posted)
                ->orWhereHas('subscriptions', $paid))
            ->withCount(['products' => $posted])
            ->withSum(['subscriptions as paid_total' => $paid], 'amount')
            ->orderBy('business_name')
            ->get();
    }
}
