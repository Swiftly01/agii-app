<?php

namespace App\Enums;

use App\Models\User;

enum AccessLevel: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Staff = 'staff';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Admin',
            self::Staff => 'Staff (role based)',
        };
    }

    // Super Admin and Admin share the admin user_type, the Spatie role tells them apart
    public function userType(): string
    {
        return $this === self::Staff ? 'staff' : 'admin';
    }

    public static function of(User $user): self
    {
        return match (true) {
            $user->isSuperAdmin() => self::SuperAdmin,
            $user->isAdmin() => self::Admin,
            default => self::Staff,
        };
    }
}
