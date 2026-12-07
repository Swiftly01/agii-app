<?php

namespace App\Services\Payments\Reset;

use App\Contracts\PaymentResetStep;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

// Runs every configured reset step so payment and commission data can start again from zero
final class PaymentDataResetter
{
    // What each step would touch as label => rows, nothing is changed
    public function preview(): Collection
    {
        return $this->steps()->mapWithKeys(fn (PaymentResetStep $step) => [$step->label() => $step->count()]);
    }

    // Runs all steps in one transaction, so a failure leaves every table exactly as it was
    public function run(): Collection
    {
        $cleared = DB::transaction(
            fn () => $this->steps()->mapWithKeys(fn (PaymentResetStep $step) => [$step->label() => $step->run()])
        );

        // Leaves an audit trail of what was wiped and when
        Log::warning('Payment data reset', $cleared->all());

        return $cleared;
    }

    // Steps come from config so a new one never needs a change here
    private function steps(): Collection
    {
        return collect(config('payment_reset.steps'))->map(fn (string $class) => app($class));
    }
}
