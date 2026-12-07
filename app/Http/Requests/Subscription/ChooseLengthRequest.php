<?php

namespace App\Http\Requests\Subscription;

use App\Services\Subscription\SubscriptionPricing;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// The subscription length a vendor picked, only lengths that are actually sold pass
class ChooseLengthRequest extends FormRequest
{
    // The route middleware already limits this to vendors
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'months' => ['required', 'integer', Rule::in(app(SubscriptionPricing::class)->durations())],
        ];
    }

    public function months(): int
    {
        return (int) $this->validated('months');
    }
}
