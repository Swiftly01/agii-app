<?php

namespace App\Http\Requests\Marketer;

use Illuminate\Foundation\Http\FormRequest;

// Bank and account number entered by the marketer
class BankAccountRequest extends FormRequest
{
    // The approved marketer middleware on the route already guards access
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bank_code' => ['required', 'string', 'max:20'],
            // Nigerian account numbers are always 10 digits
            'account_number' => ['required', 'digits:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'bank_code.required' => 'Choose your bank.',
            'account_number.digits' => 'The account number must be 10 digits.',
        ];
    }
}
