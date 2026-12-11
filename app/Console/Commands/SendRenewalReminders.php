<?php

namespace App\Console\Commands;

use App\Services\Subscription\RenewalReminderSender;
use Illuminate\Console\Command;

class SendRenewalReminders extends Command
{
    protected $signature = 'subscriptions:send-reminders';

    protected $description = 'Email vendors whose subscription is about to expire';

    public function handle(RenewalReminderSender $sender): int
    {
        $this->info("Queued {$sender->send()} reminder(s).");

        return self::SUCCESS;
    }
}
