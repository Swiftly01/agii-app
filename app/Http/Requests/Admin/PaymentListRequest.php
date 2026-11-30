<?php

namespace App\Http\Requests\Admin;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Services\Payments\PaymentFilters;
use Illuminate\Validation\Rule;

class PaymentListRequest extends AdminListRequest
{
    protected function statusEnum(): string
    {
        return PaymentStatus::class;
    }

    public function rules(): array
    {
        return parent::rules() + [
            'type' => ['nullable', Rule::enum(PaymentType::class)],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ];
    }

    // Typed filters for the payment ledger
    public function filters(): PaymentFilters
    {
        return new PaymentFilters(
            search: $this->search(),
            status: PaymentStatus::tryFrom($this->statusValue()),
            type: PaymentType::tryFrom($this->string('type')->toString()),
            from: $this->date('from')?->toImmutable(),
            to: $this->date('to')?->toImmutable(),
        );
    }
}
