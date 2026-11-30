<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Search and status filter shared by the admin spotlight, boost and payment lists
abstract class AdminListRequest extends FormRequest
{
    // Enum class whose values are the allowed status filters
    abstract protected function statusEnum(): string;

    // The admin middleware on the routes already guards access
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum($this->statusEnum())],
        ];
    }

    public function search(): ?string
    {
        return $this->string('search')->trim()->toString() ?: null;
    }

    // Raw status word from the query string, subclasses turn it into their enum
    protected function statusValue(): string
    {
        return $this->string('status')->toString();
    }
}
