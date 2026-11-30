<?php

namespace App\Models;

use App\Enums\BoostStatus;
use App\Support\ExpiryWindow;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoostSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'status',
        'payment_reference',
        'payment_method',
        'payment_details',
        'starts_at',
        'expires_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_details' => 'array',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->where('expires_at', '>', now());
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && $this->expires_at && $this->expires_at->isFuture();
    }

    // Products of this vendor that are boosted right now
    public function boostedProducts(): HasMany
    {
        return $this->hasMany(Product::class, 'user_id', 'user_id')->boosted();
    }

    public function status(): BoostStatus
    {
        return BoostStatus::resolve($this->status, $this->expires_at);
    }

    // Narrows subscriptions to one status, the same rules BoostStatus uses on a single row
    public function scopeWithStatus(Builder $query, BoostStatus $status): Builder
    {
        return match ($status) {
            BoostStatus::Pending => $query->where('status', 'pending'),
            BoostStatus::Failed => $query->where('status', 'failed'),
            BoostStatus::Expired => $query->where(fn (Builder $q) => $q
                ->where('status', 'expired')
                ->orWhere(fn (Builder $active) => $active->where('status', 'active')->where('expires_at', '<=', now()))),
            BoostStatus::ExpiringSoon => $query
                ->where('status', 'active')
                ->where('expires_at', '>', now())
                ->where('expires_at', '<=', ExpiryWindow::soonCutoff()),
            BoostStatus::Active => $query
                ->where('status', 'active')
                ->where('expires_at', '>', ExpiryWindow::soonCutoff()),
        };
    }
}
