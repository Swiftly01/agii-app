<?php

namespace App\Http\Requests\Admin;

use App\Models\Marketer;
use App\Services\Marketer\Payouts\PaidPayoutFilters;
use App\Services\Marketer\Payouts\PayoutPeriod;
use Illuminate\Foundation\Http\FormRequest;

// Filters for the paid payments page and PDF
class PaidPayoutFilterRequest extends FormRequest
{
    // The permission middleware on the route already guards access
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'marketer' => ['nullable', 'integer', 'exists:marketers,id'],
            'month' => ['nullable', 'date_format:Y-m'],
            'paid_from' => ['nullable', 'date_format:Y-m-d'],
            'paid_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:paid_from'],
        ];
    }

    public function filters(): PaidPayoutFilters
    {
        return new PaidPayoutFilters(
            $this->filled('marketer') ? Marketer::with('user')->findOrFail($this->integer('marketer')) : null,
            $this->filled('month') ? PayoutPeriod::fromKey($this->string('month')->toString()) : null,
            $this->input('paid_from') ?: null,
            $this->input('paid_to') ?: null,
        );
    }
}
