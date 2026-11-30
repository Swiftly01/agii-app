<?php

namespace App\Services\Boost;

use App\Enums\BoostStatus;
use App\Models\BoostSubscription;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

// Admin-side reads of boost subscriptions and the products they lift
final class BoostDirectory
{
    // Boost subscriptions with the vendor and their boosted products, newest first
    public function paginate(?string $search = null, ?BoostStatus $status = null): LengthAwarePaginator
    {
        return BoostSubscription::query()
            ->with([
                'user:id,first_name,last_name,email,phone',
                'user.store:id,user_id,store_name',
                'boostedProducts:id,user_id,title,slug,boost_expires_at,is_boost_carousel_pick',
            ])
            ->when($search, fn (Builder $query) => $this->applySearch($query, $search))
            ->when($status, fn (Builder $query) => $query->withStatus($status))
            ->latest()
            ->paginate(config('admin_revenue.per_page'))
            ->withQueryString();
    }

    // One subscription with its vendor, store and the products boosted right now for the detail page
    public function detail(BoostSubscription $boost): BoostSubscription
    {
        return $boost->load(['user.store', 'boostedProducts']);
    }

    // Every boost subscription the vendor has bought, newest first
    public function history(BoostSubscription $boost): Collection
    {
        return BoostSubscription::where('user_id', $boost->user_id)->latest()->get();
    }

    // Platform-wide figures for the overview cards
    public function totals(): array
    {
        return [
            'revenue' => (float) BoostSubscription::whereIn('status', ['active', 'expired'])->sum('amount'),
            'active' => BoostSubscription::active()->count(),
            'expiring_soon' => BoostSubscription::withStatus(BoostStatus::ExpiringSoon)->count(),
            'products' => Product::boosted()->count(),
        ];
    }

    // Matches the vendor's name, contact details or store, the payment reference or a boosted product title
    private function applySearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $q) use ($search) {
            $q->where('payment_reference', 'like', "%{$search}%")
                ->orWhereHas('user', fn (Builder $user) => $user
                    ->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('store', fn (Builder $store) => $store->where('store_name', 'like', "%{$search}%")))
                ->orWhereHas('boostedProducts', fn (Builder $product) => $product->where('title', 'like', "%{$search}%"));
        });
    }
}
