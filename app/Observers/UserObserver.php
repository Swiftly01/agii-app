<?php

namespace App\Observers;

use App\Models\User;
use App\Services\Access\RoleService;

// Guards admin accounts no matter which screen or controller makes the change
class UserObserver
{
    private const PROTECTED_FIELDS = ['user_type', 'email', 'phone', 'password'];

    public function saving(User $user): void
    {
        $actor = auth()->user();

        // Guests (password reset) and console commands have no acting user
        if (! $actor) {
            return;
        }

        $touchesAdmin = $user->user_type === 'admin' || $user->getOriginal('user_type') === 'admin';

        // Self upgrades such as customer to vendor stay allowed, only admin changes are blocked
        abort_if($touchesAdmin && $actor->is($user) && $user->isDirty('user_type'), 403, 'You cannot change your own access level.');

        $sensitive = ! $user->exists || $user->isDirty(self::PROTECTED_FIELDS);

        if ($touchesAdmin && $sensitive && ! $actor->is($user)) {
            abort_unless($actor->isSuperAdmin(), 403, 'Only a Super Admin can manage admin accounts.');
        }
    }

    // A demoted account must not get Super Admin back if it is promoted again later
    public function updated(User $user): void
    {
        if ($user->wasChanged('user_type') && ! $user->isAdmin() && $user->hasRole(RoleService::SUPER_ADMIN)) {
            $user->removeRole(RoleService::SUPER_ADMIN);
        }
    }

    public function deleting(User $user): void
    {
        $actor = auth()->user();

        if (! $actor || ! $user->isAdmin()) {
            return;
        }

        abort_if($actor->is($user), 403, 'You cannot delete your own account.');
        abort_unless($actor->isSuperAdmin(), 403, 'Only a Super Admin can delete admin accounts.');
    }
}
