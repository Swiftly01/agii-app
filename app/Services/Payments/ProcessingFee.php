<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\DB;

// The one place VAT is added to and removed from a charge
// Every payment is: base amount + VAT = total the customer pays, the Paystack fee is not passed on
class ProcessingFee
{
    // VAT in kobo for a base amount in kobo
    public function quote(int $amount): array
    {
        if ($amount <= 0) {
            return ['vat' => 0];
        }

        return ['vat' => (int) round($amount * config('vat.rate') / 100)];
    }

    // What the customer sees for a base amount in naira, the same figures initializeTransaction() will charge
    public function breakdown(float $naira): array
    {
        $base = (int) round($naira * 100);
        $quote = $this->quote($base);

        return [
            'base' => $naira,
            'vat' => $quote['vat'] / 100,
            'vat_rate' => (float) config('vat.rate'),
            'total' => ($base + $quote['vat']) / 100,
        ];
    }

    // Saved so VAT can be reported and removed again at verification
    public function record(string $reference, array $quote): void
    {
        if ($quote['vat'] > 0) {
            DB::table('payment_fees')->insert([
                'reference' => $reference,
                'fee_kobo' => 0, // kept for the existing column and for older rows that did carry a fee
                'vat_kobo' => $quote['vat'],
                'created_at' => now(),
            ]);
        }
    }

    // Gives payment handlers the base amount they asked for, older rows with a fee are still handled
    public function strip(array $transaction): array
    {
        $row = DB::table('payment_fees')->where('reference', $transaction['reference'] ?? '')->first();

        if ($row) {
            foreach (['amount', 'requested_amount'] as $key) {
                if (isset($transaction[$key])) {
                    $transaction[$key] -= $row->fee_kobo + $row->vat_kobo;
                }
            }
        }

        return $transaction;
    }
}
