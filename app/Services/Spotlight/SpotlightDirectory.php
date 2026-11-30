<?php

namespace App\Services\Spotlight;

use App\Enums\SpotlightStatus;
use App\Models\HeroSpotlight;
use App\Models\HeroSpotlightPayment;
use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

// Admin-side reads of the hero spotlight: who is in it, what they show, when it ends and what they paid
final class SpotlightDirectory
{
    // Spotlight vendors with their listing, payments made and expiry, latest expiry first
    public function paginate(?string $search = null, ?SpotlightStatus $status = null): LengthAwarePaginator
    {
        return HeroSpotlight::query()
            ->with(['user:id,first_name,last_name,email,phone', 'user.store:id,user_id,store_name', 'product'])
            ->withCount(['payments as paid_months' => $this->paidOnly()])
            ->withSum(['payments as total_paid' => $this->paidOnly()], 'amount')
            ->withMax(['payments as last_paid_at' => $this->paidOnly()], 'paid_at')
            ->when($search, fn (Builder $query) => $this->applySearch($query, $search))
            ->when($status, fn (Builder $query) => $query->withStatus($status))
            ->orderByDesc('expires_at')
            ->paginate(config('admin_revenue.per_page'))
            ->withQueryString();
    }

    // One slot with its vendor, store, listing and payment figures for the detail page
    public function detail(HeroSpotlight $spotlight): HeroSpotlight
    {
        return $spotlight
            ->load(['user.store', 'product'])
            ->loadCount(['payments as paid_months' => $this->paidOnly()])
            ->loadSum(['payments as total_paid' => $this->paidOnly()], 'amount')
            ->loadMax(['payments as last_paid_at' => $this->paidOnly()], 'paid_at');
    }

    // Every charge the vendor made for the slot, newest first
    public function payments(HeroSpotlight $spotlight): Collection
    {
        return $spotlight->payments()->with('product:id,title')->latest()->get();
    }

    // Platform-wide figures for the overview cards
    public function totals(): array
    {
        return [
            'vendors' => HeroSpotlight::count(),
            'live' => HeroSpotlight::where('expires_at', '>', now())->count(),
            'expiring_soon' => HeroSpotlight::withStatus(SpotlightStatus::ExpiringSoon)->count(),
            'revenue' => (float) HeroSpotlightPayment::paid()->sum('amount'),
        ];
    }

    // Matches the vendor's name, contact details or store, or the listing they showcase
    private function applySearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $q) use ($search) {
            $q->whereHas('user', fn (Builder $user) => $user
                ->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhereHas('store', fn (Builder $store) => $store->where('store_name', 'like', "%{$search}%")))
                ->orWhereHas('product', fn (Builder $product) => $product->where('title', 'like', "%{$search}%"));
        });
    }

    // Limits a payments aggregate to charges Paystack confirmed
    private function paidOnly(): Closure
    {
        return fn (Builder $query) => $query->paid();
    }
}
