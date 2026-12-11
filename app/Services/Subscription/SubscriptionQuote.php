<?php

namespace App\Services\Subscription;

// What one subscription length costs, every figure already rounded to kobo
final readonly class SubscriptionQuote
{
    public function __construct(
        public int $months,
        public string $label,
        public float $discountPercent,
        public float $listPrice,
        public float $discountAmount,
        public float $subtotal,
        public float $vatRate,
        public float $vatAmount,
        public float $total,
    ) {}

    // The price per month before VAT and the Paystack fee
    public function perMonth(): float
    {
        return round($this->subtotal / $this->months, 2);
    }

    public function subtotalKobo(): int
    {
        return (int) round($this->subtotal * 100);
    }

    public function totalKobo(): int
    {
        return (int) round($this->total * 100);
    }

    // Same keys the checkout flow and Paystack metadata already read
    public function toArray(): array
    {
        return [
            'subtotal' => $this->subtotal,
            'vat_amount' => $this->vatAmount,
            'vat_rate' => $this->vatRate,
            'total' => $this->total,
            'total_kobo' => $this->totalKobo(),
            'discount_percent' => $this->discountPercent,
            'discount_amount' => $this->discountAmount,
        ];
    }
}
