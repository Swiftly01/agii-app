<?php

namespace App\Http\Requests\Admin;

use App\Enums\AccessLevel;
use App\Services\Access\RoleService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Used when changing the access level of an existing account
class AdminAccessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isSuperAdmin();
    }

    public function rules(): array
    {
        return [
            'access_level' => ['required', Rule::enum(AccessLevel::class)],
            'roles' => ['array'],
            // Super Admin is chosen through access_level, never as a plain role
            'roles.*' => [Rule::exists('roles', 'name'), Rule::notIn([RoleService::SUPER_ADMIN])],
        ];
    }
}
