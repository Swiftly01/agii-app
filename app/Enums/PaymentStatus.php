<?php

namespace App\Enums;

// One status vocabulary for every payment source, each source maps its own words onto these
enum PaymentStatus: string
{
    case Pending = 'pending';
    case Successful = 'successful';
    case Failed = 'failed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Successful => 'Successful',
            self::Failed => 'Failed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'bg-warning text-dark',
            self::Successful => 'bg-success',
            self::Failed => 'bg-danger',
            self::Cancelled => 'bg-secondary',
        };
    }
}
