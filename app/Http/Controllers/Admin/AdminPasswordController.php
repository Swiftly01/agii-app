<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResetAdminPasswordRequest;
use App\Models\User;
use App\Services\Access\PasswordService;

// A Super Admin resetting someone else's password
class AdminPasswordController extends Controller
{
    public function __construct(private readonly PasswordService $passwords) {}

    public function edit(User $user)
    {
        $this->ensureResettable($user);

        return view('admin.accounts.password', ['user' => $user, 'isOwn' => false]);
    }

    public function update(ResetAdminPasswordRequest $request, User $user)
    {
        $this->ensureResettable($user);

        $this->passwords->change($user, $request->validated('password'));

        return redirect()->route('admin.accounts.index')->with('success', "Password changed for {$user->name}.");
    }

    // Own password goes through the form that asks for the current one
    private function ensureResettable(User $user): void
    {
        abort_unless($user->isAdmin() || $user->isStaff(), 404);
        abort_if($user->is(auth()->user()), 403, 'Use "Change Password" for your own account.');
    }
}
