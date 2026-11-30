<?php

namespace App\Contracts;

use App\Enums\PaymentType;
use App\Services\Payments\PaymentDetail;
use Illuminate\Database\Query\Builder;

// One kind of payment the admin payments list can read
interface PaymentRecordSource
{
    public function type(): PaymentType;

    // Rows shaped as: type, record_id, user_id, description, reference, amount, status, created_at
    public function query(): Builder;

    // Full detail of one payment, null when the id does not exist
    public function find(int $id): ?PaymentDetail;
}
