<?php

namespace App\Http\Requests\Admin;

use App\Support\PhoneNumber;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreAdminAccountRequest extends AdminAccessRequest
{
    // Stored in the same format that login searches for
    protected function prepareForValidation(): void
    {
        $phone = PhoneNumber::normalize((string) $this->input('phone'), (string) config('phone_verification.default_country_code', '234'));

        $this->merge(['phone' => $phone ?? $this->input('phone')]);
    }

    public function rules(): array
    {
        return parent::rules() + [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:20', Rule::unique('users', 'phone')],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }
}
