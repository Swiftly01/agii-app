<?php

namespace App\Services\Access;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

// All role writes live here so controllers stay thin
class RoleService
{
    public const OPERATIONS_MANAGER = 'Operations Manager';

    public function save(Role $role, array $data): Role
    {
        return DB::transaction(function () use ($role, $data) {
            // The seeded role keeps its name because the seeder looks it up by name
            if ($role->name !== self::OPERATIONS_MANAGER) {
                $role->name = $data['name'];
            }

            $role->guard_name = 'web';
            $role->save();
            $role->syncPermissions($data['permissions'] ?? []);

            return $role;
        });
    }

    public function delete(Role $role): void
    {
        abort_if($role->name === self::OPERATIONS_MANAGER, 403, 'This role cannot be deleted.');

        $role->delete();
    }

    public function addMember(Role $role, User $user): void
    {
        $user->assignRole($role);
    }

    public function removeMember(Role $role, User $user): void
    {
        $user->removeRole($role);
    }
}
