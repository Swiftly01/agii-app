<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Access\RoleService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleMemberController extends Controller
{
    public function __construct(private readonly RoleService $roles) {}

    public function store(Request $request, Role $role)
    {
        $data = $request->validate(['email' => ['required', 'email']]);

        // Only staff accounts can hold admin roles
        $user = User::where('user_type', 'staff')->where('email', $data['email'])->first();

        if (! $user) {
            return back()->withErrors(['email' => 'No staff account uses that email.']);
        }

        $this->roles->addMember($role, $user);

        return back()->with('success', "{$user->name} added to {$role->name}.");
    }

    public function destroy(Role $role, User $user)
    {
        $this->roles->removeMember($role, $user);

        return back()->with('success', "{$user->name} removed from {$role->name}.");
    }
}
