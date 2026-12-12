<?php

namespace App\Services\Access;

use App\Enums\AccessLevel;
use App\Models\User;
use App\Services\Staff\StaffProfileProvisioner;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class AdminAccountService
{
    public function __construct(private readonly StaffProfileProvisioner $staffProfiles) {}

    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $level = AccessLevel::from($data['access_level']);

            $user = new User;

            // forceFill because these are trusted, validated values and the password cast hashes it
            $user->forceFill([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'user_type' => $level->userType(),
                'email_verified_at' => now(),
                'terms_accepted' => true,
            ])->save();

            $this->applyAccess($user, $level, $data['roles'] ?? []);

            return $user;
        });
    }

    public function changeAccess(User $user, AccessLevel $level, array $roles = []): void
    {
        DB::transaction(function () use ($user, $level, $roles) {
            $user->forceFill(['user_type' => $level->userType()])->save();

            $this->applyAccess($user, $level, $roles);
        });
    }

    private function applyAccess(User $user, AccessLevel $level, array $roles): void
    {
        $user->syncRoles(match ($level) {
            AccessLevel::SuperAdmin => [Role::findOrCreate(RoleService::SUPER_ADMIN, 'web')],
            AccessLevel::Admin => [],
            AccessLevel::Staff => $roles,
        });

        if ($level === AccessLevel::Staff) {
            $this->staffProfiles->ensureFor($user);
        }
    }
}
