<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\DB;

// The one place VAT is added to and removed from a charge
// We charge base amount + VAT, Paystack adds its own fee on top for the customer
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

    // What the customer sees for a base amount in naira, including the fee Paystack adds at checkout
    public function breakdown(float $naira): array
    {
        $base = (int) round($naira * 100);
        $quote = $this->quote($base);

        $total = $base + $quote['vat'];
        $fee = $this->paystackFee($total);

        return [
            'base' => $naira,
            'paystack_fee' => $fee / 100,
            'vat' => $quote['vat'] / 100,
            'vat_rate' => (float) config('vat.rate'),
            'total' => ($total + $fee) / 100,
        ];
    }

    // Paystack adds this itself on its checkout page, so it is shown here but never added to the charge
    // Local rates: 1.5% plus ₦100 (waived under ₦2,500), capped at ₦2,000
    private function paystackFee(int $amount): int
    {
        if ($amount <= 0 || ! config('paystack.customer_pays_fees')) {
            return 0;
        }

        $gross = (int) ceil($amount * 1000 / 985);

        if ($gross >= 250000) {
            $gross = (int) ceil(($amount + 10000) * 1000 / 985);
        }

        return min($gross - $amount, 200000);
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
        // Verify, reverify and the webhook dispatcher can all pass the same data here, VAT must come off once
        if (! empty($transaction['vat_stripped'])) {
            return $transaction;
        }

        $row = DB::table('payment_fees')->where('reference', $transaction['reference'] ?? '')->first();

        if ($row) {
            foreach (['amount', 'requested_amount'] as $key) {
                if (isset($transaction[$key])) {
                    $transaction[$key] -= $row->fee_kobo + $row->vat_kobo;
                }
            }

            $transaction['vat_stripped'] = true;
        }

        return $transaction;
    }
}
