<?php

namespace App\Http\Requests\Admin;

use App\Models\Marketer;
use App\Services\Marketer\Payouts\PayoutPeriod;
use Illuminate\Foundation\Http\FormRequest;

// Filters for the payouts page and PDF
class MarketerPayoutFilterRequest extends FormRequest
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
        ];
    }

    public function marketer(): ?Marketer
    {
        return $this->filled('marketer') ? Marketer::with('user')->findOrFail($this->integer('marketer')) : null;
    }

    public function period(): ?PayoutPeriod
    {
        return $this->filled('month') ? PayoutPeriod::fromKey($this->string('month')->toString()) : null;
    }
}
