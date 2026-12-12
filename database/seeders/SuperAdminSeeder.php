<?php

namespace Database\Seeders;

use App\Enums\AccessLevel;
use App\Models\User;
use App\Services\Access\AdminAccountService;
use App\Services\Access\PasswordService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    public function run(AdminAccountService $accounts, PasswordService $passwords): void
    {
        $email = config('super_admin.email');
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->command?->error("No account uses {$email}.");

            return;
        }

        // Running the seeder again must not overwrite a password changed since
        if ($user->isSuperAdmin()) {
            $this->command?->info("{$email} is already a Super Admin, nothing changed.");

            return;
        }

        $configured = config('super_admin.password');
        $password = $configured ?: Str::password(20);

        DB::transaction(function () use ($accounts, $passwords, $user, $password) {
            $accounts->changeAccess($user, AccessLevel::SuperAdmin);
            $passwords->change($user, $password);

            // An unverified account could be stopped by the 'verified' middleware
            $user->forceFill(['email_verified_at' => $user->email_verified_at ?? now()])->save();
        });

        $this->command?->info("{$email} is now a Super Admin.");

        if (! $configured) {
            $this->command?->warn("Generated password (shown once): {$password}");
        }
    }
}
