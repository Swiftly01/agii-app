<?php

namespace App\Services\Subscription;

use App\Contracts\PaystackChargeHandler;
use App\Models\VendorSubscription;
use App\Services\PaystackService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

// The one place a subscription payment is confirmed, the callback pages, the webhook and the admin reverify all use it
final class SubscriptionActivator implements PaystackChargeHandler
{
    // Only these can still be settled, an active or closed subscription is left alone
    private const SETTLEABLE = ['pending', 'failed'];

    public function __construct(private readonly PaystackService $paystack) {}

    // Asks Paystack what happened to the payment and settles the subscription to match, safe to repeat
    public function settle(string $reference): SettlementOutcome
    {
        $subscription = VendorSubscription::where('payment_reference', $reference)->first();

        if (! $subscription) {
            return SettlementOutcome::NotFound;
        }

        if ($subscription->status === VendorSubscription::STATUS_ACTIVE) {
            return SettlementOutcome::AlreadyActive;
        }

        if (! in_array($subscription->status, self::SETTLEABLE, true)) {
            return SettlementOutcome::Closed;
        }

        $verification = $this->paystack->verifyTransaction($reference);

        // An unreachable Paystack says nothing about the payment, so the subscription is not touched
        if (empty($verification['status']) || empty($verification['data'])) {
            return SettlementOutcome::VerificationUnavailable;
        }

        return $this->apply($subscription, $verification['data']);
    }

    // Webhook path for buyers who paid but never came back to the site, references that are not ours are ignored
    public function activateFromWebhook(string $reference, array $transaction): void
    {
        $subscription = VendorSubscription::where('payment_reference', $reference)->first();

        if ($subscription && in_array($subscription->status, self::SETTLEABLE, true)) {
            $this->apply($subscription, $transaction);
        }
    }

    // Turns Paystack's record of the charge into a subscription status
    private function apply(VendorSubscription $subscription, array $transaction): SettlementOutcome
    {
        $status = $transaction['status'] ?? null;

        if ($status === 'success') {
            // Only the exact base amount we asked for counts, the VAT is stripped from Paystack's amount
            $expected = (int) round($subscription->subtotal * 100);
            $paid = (int) ($transaction['requested_amount'] ?? $transaction['amount'] ?? 0);

            if ($expected !== $paid) {
                Log::error('Subscription payment amount mismatch', [
                    'subscription_id' => $subscription->id,
                    'expected_kobo' => $expected,
                    'paystack_requested_amount' => $transaction['requested_amount'] ?? null,
                    'paystack_amount' => $transaction['amount'] ?? null,
                ]);

                return SettlementOutcome::AmountMismatch;
            }

            $this->activate($subscription, $transaction);

            return SettlementOutcome::Activated;
        }

        if (in_array($status, ['failed', 'reversed'], true)) {
            $subscription->update([
                'status' => 'failed',
                'payment_details' => [
                    'gateway_response' => $transaction['gateway_response'] ?? null,
                    'message' => $transaction['message'] ?? null,
                    'reference' => $subscription->payment_reference,
                ],
            ]);

            return SettlementOutcome::Failed;
        }

        // Abandoned, ongoing or processing, the buyer may still finish paying
        return SettlementOutcome::StillPending;
    }

    private function activate(VendorSubscription $subscription, array $transaction): void
    {
        DB::transaction(function () use ($subscription, $transaction) {
            // Re-read under lock so a callback and a webhook racing cannot activate twice
            $locked = VendorSubscription::whereKey($subscription->id)->lockForUpdate()->first();

            if ($locked->status === VendorSubscription::STATUS_ACTIVE) {
                return;
            }

            $locked->update([
                'status' => VendorSubscription::STATUS_ACTIVE,
                'payment_method' => $transaction['channel'] ?? 'paystack',
                'payment_details' => [
                    'gateway_response' => $transaction['gateway_response'] ?? null,
                    'channel' => $transaction['channel'] ?? null,
                    'ip_address' => $transaction['ip_address'] ?? null,
                    'paid_at' => $transaction['paid_at'] ?? null,
                    'transaction_date' => $transaction['transaction_date'] ?? null,
                    'currency' => $transaction['currency'] ?? null,
                    'fees' => isset($transaction['fees']) ? $transaction['fees'] / 100 : null,
                    'reference' => $transaction['reference'] ?? $locked->payment_reference,
                ],
                'starts_at' => now(),
                'expires_at' => $this->expiresAt($locked),
            ]);
        });
    }

    private function expiresAt(VendorSubscription $subscription)
    {
        // An early renewal starts counting from the current end date, so no paid days are lost
        $current = VendorSubscription::active()
            ->where('user_id', $subscription->user_id)
            ->whereKeyNot($subscription->id)
            ->max('expires_at');
        $from = $current ? Carbon::parse($current) : now();

        return $subscription->billing_cycle === 'yearly'
            ? $from->addYears((int) ceil($subscription->months / 12))
            : $from->addMonths($subscription->months);
    }
}
