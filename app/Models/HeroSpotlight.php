<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Enums\SpotlightStatus;
use App\Support\ExpiryWindow;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// A vendor's single paid slot in the homepage hero carousel
class HeroSpotlight extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        // Filled by the admin list's withMax aggregate
        'last_paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Paid up and pointing at a listing buyers can actually open
    public function scopeLive(Builder $query): Builder
    {
        return $query
            ->where('expires_at', '>', now())
            ->whereHas('product', fn (Builder $product) => $product->where('status', ProductStatus::Active->value));
    }

    public function isActive(): bool
    {
        return $this->expires_at->isFuture();
    }

    // Every charge this vendor made for the slot, payments belong to the vendor not to the slot
    public function payments(): HasMany
    {
        return $this->hasMany(HeroSpotlightPayment::class, 'user_id', 'user_id');
    }

    public function status(): SpotlightStatus
    {
        return SpotlightStatus::forExpiry($this->expires_at);
    }

    // Paid up and the chosen listing is open to buyers, otherwise the slot is paid for but invisible
    public function isShowing(): bool
    {
        return $this->isActive() && $this->product?->status === ProductStatus::Active->value;
    }

    // Narrows slots to one status, the same rules SpotlightStatus uses on a single row
    public function scopeWithStatus(Builder $query, SpotlightStatus $status): Builder
    {
        return match ($status) {
            SpotlightStatus::Expired => $query->where('expires_at', '<=', now()),
            SpotlightStatus::ExpiringSoon => $query
                ->where('expires_at', '>', now())
                ->where('expires_at', '<=', ExpiryWindow::soonCutoff()),
            SpotlightStatus::Active => $query->where('expires_at', '>', ExpiryWindow::soonCutoff()),
        };
    }
}
