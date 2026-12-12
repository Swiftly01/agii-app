<?php

namespace App\Services\Access;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

// All role writes live here so controllers stay thin
class RoleService
{
    public const OPERATIONS_MANAGER = 'Operations Manager';

    // Managed only through Admin Management, never through the role screens
    public const SUPER_ADMIN = 'Super Admin';

    public function save(Role $role, array $data): Role
    {
        $this->ensureEditable($role);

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

        $this->ensureEditable($role);

        $role->delete();
    }

    public function addMember(Role $role, User $user): void
    {
        $this->ensureEditable($role);

        $user->assignRole($role);
    }

    public function removeMember(Role $role, User $user): void
    {
        $this->ensureEditable($role);

        $user->removeRole($role);
    }

    private function ensureEditable(Role $role): void
    {
        abort_if($role->name === self::SUPER_ADMIN, 403, 'The Super Admin role is protected.');
    }
}
