<?php

namespace App\Enums;

use App\Support\ExpiryWindow;
use Carbon\CarbonInterface;

// Where a boost subscription stands, the stored status plus its expiry date
enum BoostStatus: string
{
    case Active = 'active';
    case ExpiringSoon = 'expiring_soon';
    case Expired = 'expired';
    case Pending = 'pending';
    case Failed = 'failed';

    // Nothing flips stored "active" rows to "expired", so an active row past its date reads as expired here
    public static function resolve(string $stored, ?CarbonInterface $expiresAt): self
    {
        return match (true) {
            $stored === 'pending' => self::Pending,
            $stored === 'failed' => self::Failed,
            $stored === 'expired', $expiresAt === null, $expiresAt->isPast() => self::Expired,
            ExpiryWindow::endsSoon($expiresAt) => self::ExpiringSoon,
            default => self::Active,
        };
    }

    // Boosting products right now
    public function isLive(): bool
    {
        return in_array($this, [self::Active, self::ExpiringSoon], true);
    }

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::ExpiringSoon => 'Expiring Soon',
            self::Expired => 'Expired',
            self::Pending => 'Pending Payment',
            self::Failed => 'Failed',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Active => 'bg-success',
            self::ExpiringSoon => 'bg-warning text-dark',
            self::Expired => 'bg-secondary',
            self::Pending => 'bg-info text-dark',
            self::Failed => 'bg-danger',
        };
    }
}
