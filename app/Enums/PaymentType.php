<?php

namespace App\Enums;

// What a payment was made for
enum PaymentType: string
{
    case Subscription = 'subscription';
    case Boost = 'boost';
    case Spotlight = 'spotlight';

    public function label(): string
    {
        return match ($this) {
            self::Subscription => 'Vendor Subscription',
            self::Boost => 'Product Boost',
            self::Spotlight => 'Hero Spotlight',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Subscription => 'fa-id-card',
            self::Boost => 'fa-rocket',
            self::Spotlight => 'fa-star',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Subscription => 'bg-primary',
            self::Boost => 'bg-info text-dark',
            self::Spotlight => 'bg-dark',
        };
    }
}
