<?php

namespace App\Enums;

use App\Support\ExpiryWindow;
use Carbon\CarbonInterface;

// Where a vendor's hero spotlight slot stands, worked out from its expiry date
enum SpotlightStatus: string
{
    case Active = 'active';
    case ExpiringSoon = 'expiring_soon';
    case Expired = 'expired';

    public static function forExpiry(CarbonInterface $expiresAt): self
    {
        return match (true) {
            $expiresAt->isPast() => self::Expired,
            ExpiryWindow::endsSoon($expiresAt) => self::ExpiringSoon,
            default => self::Active,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::ExpiringSoon => 'Expiring Soon',
            self::Expired => 'Expired',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Active => 'bg-success',
            self::ExpiringSoon => 'bg-warning text-dark',
            self::Expired => 'bg-secondary',
        };
    }
}
