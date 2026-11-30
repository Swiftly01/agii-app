<?php

namespace App\Services\Payments;

use App\Models\User;

// Everything the admin sees on a single payment's page
final readonly class PaymentDetail
{
    // Sections are shaped as heading => [label => value], each source decides what is worth showing
    public function __construct(
        public PaymentRecord $record,
        public ?User $user,
        public array $sections,
    ) {}
}
