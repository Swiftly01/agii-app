<?php

namespace App\Http\Requests\Chat;

use Illuminate\Foundation\Http\FormRequest;

class SendMessageRequest extends FormRequest
{
    // Only thread members may post
    public function authorize(): bool
    {
        return $this->user()->can('send', $this->route('conversation'));
    }

    public function rules(): array
    {
        return ['message' => ['required', 'string', 'max:1000']];
    }
}
