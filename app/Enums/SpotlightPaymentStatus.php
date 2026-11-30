<?php

namespace App\Enums;

// Mirrors the hero_spotlight_payments.status column
enum SpotlightPaymentStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Paid => 'Paid',
            self::Failed => 'Failed',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'bg-warning text-dark',
            self::Paid => 'bg-success',
            self::Failed => 'bg-danger',
        };
    }
}
