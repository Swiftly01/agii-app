<?php

namespace App\Http\Requests\Chat;

use App\Services\Chat\ContactDirectory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateGroupRequest extends FormRequest
{
    public function rules(): array
    {
        // Members must come from the user's own contact list
        $allowed = app(ContactDirectory::class)->contactsFor($this->user())->pluck('id')->all();

        return [
            'name' => ['required', 'string', 'max:255'],
            'members' => ['required', 'array', 'min:1'],
            'members.*' => [Rule::in($allowed)],
        ];
    }
}
