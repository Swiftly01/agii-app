<?php

namespace App\Console\Commands;

use App\Enums\AccessLevel;
use App\Models\User;
use App\Services\Access\AdminAccountService;
use Illuminate\Console\Command;

class MakeSuperAdmin extends Command
{
    protected $signature = 'admin:make-super {email}';

    protected $description = 'Give an existing admin account Super Admin access';

    public function handle(AdminAccountService $accounts): int
    {
        $user = User::where('email', $this->argument('email'))->where('user_type', 'admin')->first();

        if (! $user) {
            $this->error('No admin account uses that email.');

            return self::FAILURE;
        }

        $accounts->changeAccess($user, AccessLevel::SuperAdmin);

        $this->info("{$user->email} is now a Super Admin.");

        return self::SUCCESS;
    }
}
