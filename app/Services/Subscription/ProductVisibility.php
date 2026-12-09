<?php

namespace App\Services\Subscription;

use App\Models\Marketer;
use App\Services\Marketer\ProductPostingPolicy;
use Illuminate\Database\Eloquent\Builder;

// Decides whether products of vendors without an active subscription stay visible to buyers
final class ProductVisibility
{
    public function __construct(private readonly ProductPostingPolicy $policy) {}

    // The switch in .env, off by default so every listing stays visible until it is turned on
    public function isEnabled(): bool
    {
        return (bool) config('subscription.hide_unsubscribed_products');
    }

    // Narrows a product query to owners who may be seen, a no-op while the switch is off
    public function constrain(Builder $products): Builder
    {
        if (! $this->isEnabled()) {
            return $products;
        }

        return match ($this->policy->mode()) {
            'all_vendors' => $products->whereHas('user', fn (Builder $owner) => $this->notCovered($owner, false)),
            'marketer_vendors' => $products->whereHas('user', fn (Builder $owner) => $this->notCovered($owner, true)),
            default => $products,
        };
    }

    // Owners the rule does not cover (including vendors of an exempt marketer), or covered owners who hold an active subscription
    private function notCovered(Builder $owner, bool $marketerVendorsOnly): Builder
    {
        return $owner->where(function (Builder $q) use ($marketerVendorsOnly) {
            $q->where('user_type', '!=', 'vendor')
                ->orWhereHas('subscriptions', fn (Builder $subscription) => $subscription->active())
                ->orWhereIn('referred_by', Marketer::subscriptionExempt()->select('user_id'));

            if ($marketerVendorsOnly) {
                $q->orWhereNull('referred_by')
                    ->orWhereNotIn('referred_by', Marketer::query()->select('user_id'));
            }
        });
    }
}
