<?php

namespace Database\Seeders;

use App\Enums\AdminPermission;
use App\Services\Access\RoleService;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (AdminPermission::values() as $name) {
            Permission::findOrCreate($name, 'web');
        }

        Role::findOrCreate(RoleService::SUPER_ADMIN, 'web');

        $role = Role::findOrCreate(RoleService::OPERATIONS_MANAGER, 'web');

        // Defaults apply on first run only, so later edits in the panel survive a reseed
        if ($role->wasRecentlyCreated) {
            $role->syncPermissions(AdminPermission::values());
        }
    }
}
