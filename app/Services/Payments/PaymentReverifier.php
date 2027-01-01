<?php

namespace App\Services\Payments;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Models\VendorSubscription;
use App\Services\PaystackService;

// Checks a stuck payment against Paystack and settles it through whichever feature owns it
final class PaymentReverifier
{
    public function __construct(
        private readonly PaymentLedger $ledger,
        private readonly PaystackService $paystack,
        private readonly PaystackWebhookDispatcher $dispatcher,
    ) {}

    public function reverify(PaymentType $type, int $id): ReverifyResult
    {
        $record = $this->ledger->find($type, $id)->record;

        if ($record->status === PaymentStatus::Successful) {
            return new ReverifyResult(true, 'This payment is already marked successful.');
        }

        if ($record->status === PaymentStatus::Cancelled) {
            return new ReverifyResult(false, 'This payment was cancelled and cannot be reactivated.');
        }

        if (! $record->reference) {
            return new ReverifyResult(false, 'This payment has no Paystack reference to check.');
        }

        $verification = $this->paystack->verifyTransaction($record->reference);

        if (empty($verification['status']) || empty($verification['data'])) {
            return new ReverifyResult(false, 'Paystack could not be reached or does not know this reference. Try again shortly.');
        }

        $transaction = $verification['data'];

        if (($transaction['status'] ?? null) !== 'success') {
            return new ReverifyResult(false, 'Paystack reports this payment as "' . ($transaction['status'] ?? 'unknown') . '", so it was not completed and nothing was activated.');
        }

        // Say exactly what differs, the handlers only log it
        $expected = $this->expectedKobo($type, $id, (float) $record->amount);
        $paid = (int) ($transaction['requested_amount'] ?? $transaction['amount'] ?? 0);

        if ($expected !== $paid) {
            return new ReverifyResult(false, sprintf(
                'Paystack received ₦%s but this payment is for ₦%s, so it was not activated.',
                number_format($paid / 100, 2),
                number_format($expected / 100, 2),
            ));
        }

        // Paystack confirms the charge, the handler that owns the reference does the activating
        $this->dispatcher->dispatch(['event' => 'charge.success', 'data' => $transaction]);

        // The handlers log their own failures, so the real outcome is read back from the record
        $settled = $this->ledger->find($type, $id)->record->status === PaymentStatus::Successful;

        return $settled
            ? new ReverifyResult(true, 'Payment confirmed with Paystack and activated.')
            : new ReverifyResult(false, 'Paystack confirms the charge but it could not be activated, for example the amount differs. Check the application log.');
    }

    // Verification returns the amount without VAT, and subscriptions list their total with VAT
    private function expectedKobo(PaymentType $type, int $id, float $listed): int
    {
        $subtotal = $type === PaymentType::Subscription ? VendorSubscription::whereKey($id)->value('subtotal') : null;

        return (int) round(($subtotal ?? $listed) * 100);
    }
}
