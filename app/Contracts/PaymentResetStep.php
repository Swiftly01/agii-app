<?php

namespace App\Contracts;

// One piece of payment data that payments:reset clears or zeroes
interface PaymentResetStep
{
    // Name shown in the command's summary table
    public function label(): string;

    // Rows this step would touch, used by the dry run and the confirmation summary
    public function count(): int;

    // Clears or zeroes the rows and returns how many it touched
    public function run(): int;
}
