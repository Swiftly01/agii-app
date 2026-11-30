<?php

namespace App\Services\Payments;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use Carbon\CarbonImmutable;

// One payment row, whichever table it came from
final readonly class PaymentRecord
{
    public function __construct(
        public PaymentType $type,
        public int $id,
        public string $payer,
        public ?string $email,
        public string $description,
        public ?string $reference,
        public float $amount,
        public PaymentStatus $status,
        public CarbonImmutable $createdAt,
    ) {}

    // Builds a record from a ledger row joined with the paying user
    public static function fromRow(object $row): self
    {
        $type = PaymentType::from($row->type);

        return new self(
            type: $type,
            id: (int) $row->record_id,
            payer: trim("{$row->first_name} {$row->last_name}"),
            email: $row->email,
            description: $row->description ?: $type->label(),
            reference: $row->reference,
            amount: (float) $row->amount,
            status: PaymentStatus::from($row->status),
            createdAt: CarbonImmutable::parse($row->created_at),
        );
    }
}
