<?php

namespace App\Services\Payments\Reset\Steps;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

// Removes the boost from products, the products themselves stay
final class BoostedProductsStep extends ModelResetStep
{
    public function label(): string
    {
        return 'Boosted products';
    }

    // Products that carry a boost expiry or a carousel pick, expired boosts included
    protected function query(): Builder
    {
        return Product::query()->where(fn (Builder $product) => $product
            ->whereNotNull('boost_expires_at')
            ->orWhere('is_boost_carousel_pick', true));
    }

    // Goes through the base query so updated_at is not touched
    protected function apply(Builder $query): int
    {
        return $query->toBase()->update([
            'boost_expires_at' => null,
            'is_boost_carousel_pick' => false,
        ]);
    }
}
