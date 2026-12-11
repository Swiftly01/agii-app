<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\DB;

// The one place VAT and the Paystack fee are added to and removed from a charge
// Every payment is: base amount + VAT + Paystack fee = total the customer pays
class ProcessingFee
{
    // Fee and VAT in kobo for a base amount in kobo
    public function quote(int $amount): array
    {
        if ($amount <= 0) {
            return ['fee' => 0, 'vat' => 0];
        }

        $vat = (int) round($amount * config('vat.rate') / 100);

        return ['fee' => $this->fee($amount + $vat), 'vat' => $vat];
    }

    // Paystack takes its fee out of the whole charge, so the fee is grossed up until what is left covers $net
    // Fee is rate% of the charge plus the flat part, the flat part is waived on charges under the threshold, and the fee is capped
    private function fee(int $net): int
    {
        $rate = config('payment_fee.rate') / 100;
        $flat = config('payment_fee.flat') * 100;
        $cap = config('payment_fee.cap') * 100;
        $waivedBelow = config('payment_fee.flat_waived_below') * 100;

        $charge = $net / (1 - $rate);

        if ($charge >= $waivedBelow) {
            $charge = ($net + $flat) / (1 - $rate);
        }

        // Rounded up so Paystack never takes more than the customer covered
        return (int) min(ceil($charge) - $net, $cap);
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
            'fee' => $quote['fee'] / 100,
            'total' => ($base + $quote['fee'] + $quote['vat']) / 100,
        ];
    }

    // Saved so VAT can be reported and the extras removed again at verification
    public function record(string $reference, array $quote): void
    {
        if ($quote['fee'] > 0 || $quote['vat'] > 0) {
            DB::table('payment_fees')->insert([
                'reference' => $reference,
                'fee_kobo' => $quote['fee'],
                'vat_kobo' => $quote['vat'],
                'created_at' => now(),
            ]);
        }
    }

    // Gives payment handlers the base amount they asked for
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
