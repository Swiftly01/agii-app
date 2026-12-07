<?php

namespace App\Console\Commands;

use App\Services\Payments\Reset\PaymentDataResetter;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class ResetPaymentData extends Command
{
    protected $signature = 'payments:reset
        {--dry-run : Only show what would be cleared}
        {--force : Skip the confirmation prompt}
        {--allow-live-key : Run even though a live Paystack key is configured}';

    protected $description = 'Clear test payments, subscriptions, commissions and marketer earnings so auditing starts from zero';

    public function handle(PaymentDataResetter $resetter): int
    {
        if ($this->usesLiveKey() && ! $this->option('allow-live-key')) {
            $this->error('A live Paystack key is configured, so these records may be real payments. Run this before switching keys, or pass --allow-live-key if you are sure.');

            return self::FAILURE;
        }

        $this->showCounts('Rows affected', $resetter->preview());

        if ($this->option('dry-run')) {
            $this->info('Dry run only, nothing was changed.');

            return self::SUCCESS;
        }

        if (! $this->confirmed()) {
            $this->warn('Cancelled, nothing was changed.');

            return self::FAILURE;
        }

        $this->showCounts('Rows cleared', $resetter->run());
        $this->info('Payment data was reset.');

        return self::SUCCESS;
    }

    // Live keys start with sk_live_, test keys with sk_test_
    private function usesLiveKey(): bool
    {
        return str_starts_with((string) config('paystack.secret_key'), 'sk_live_');
    }

    // --force skips the prompt for scripted runs, otherwise the backup question must be answered yes
    private function confirmed(): bool
    {
        return $this->option('force')
            || $this->confirm('This permanently deletes the data above. Have you backed up the database?');
    }

    // Prints the label => rows pairs as a table
    private function showCounts(string $heading, Collection $counts): void
    {
        $this->table(['Data', $heading], $counts->map(fn (int $rows, string $label) => [$label, $rows])->values()->all());
    }
}
