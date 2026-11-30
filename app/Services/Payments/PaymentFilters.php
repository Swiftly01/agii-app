<?php

namespace App\Services\Payments;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use Carbon\CarbonImmutable;

// Everything the admin can narrow the payments list by
final readonly class PaymentFilters
{
    public function __construct(
        public ?string $search = null,
        public ?PaymentStatus $status = null,
        public ?PaymentType $type = null,
        public ?CarbonImmutable $from = null,
        public ?CarbonImmutable $to = null,
    ) {}
}
