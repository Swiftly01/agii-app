<?php

namespace App\Http\Requests\Admin;

use App\Services\Marketer\Payouts\PayoutPeriod;
use Illuminate\Foundation\Http\FormRequest;

// Input of the "Mark month as paid" confirmation
class MarkPayoutPaidRequest extends FormRequest
{
    // The permission middleware on the route already guards access
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'month' => ['required', 'date_format:Y-m'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_reference' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function period(): PayoutPeriod
    {
        return PayoutPeriod::fromKey($this->validated('month'));
    }
}
