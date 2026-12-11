<?php

namespace App\Services\Subscription;

use App\Models\PaymentPlan;
use Illuminate\Support\Collection;
use InvalidArgumentException;

// The one place that prices a marketer vendor subscription: length discount first, then VAT
final class SubscriptionPricing
{
    // The active plan the subscription is sold under, or a specific one by id
    public function plan(?int $id = null): PaymentPlan
    {
        return PaymentPlan::active()
            ->byType(config('subscription.plan_type'))
            ->when($id, fn ($query) => $query->whereKey($id))
            ->orderBy('sort_order')
            ->firstOrFail();
    }

    // Month counts a vendor can subscribe for
    public function durations(): array
    {
        return array_keys(config('subscription.durations'));
    }

    // A quote for every available length, shortest first
    public function options(PaymentPlan $plan): Collection
    {
        return collect($this->durations())->map(fn (int $months) => $this->quote($plan, $months));
    }

    public function quote(PaymentPlan $plan, int $months): SubscriptionQuote
    {
        $duration = config("subscription.durations.{$months}")
            ?? throw new InvalidArgumentException("No subscription is sold for {$months} months.");

        $listPrice = round((float) $plan->monthly_price * $months, 2);
        $discountAmount = round($listPrice * $duration['discount'] / 100, 2);
        $payable = round($listPrice - $discountAmount, 2);

        // VAT is added on top of the discounted price, the Paystack fee is added at checkout
        $vatRate = (float) config('vat.rate');
        $vatAmount = round($payable * $vatRate / 100, 2);
        $subtotal = $payable;
        $total = round($payable + $vatAmount, 2);

        return new SubscriptionQuote(
            months: $months,
            label: $duration['label'],
            discountPercent: (float) $duration['discount'],
            listPrice: $listPrice,
            discountAmount: $discountAmount,
            subtotal: $subtotal,
            vatRate: $vatRate,
            vatAmount: $vatAmount,
            total: $total,
        );
    }
}
