<?php

namespace App\Services\Subscription;

use App\Exceptions\SubscriptionCheckoutFailed;
use App\Models\PaymentPlan;
use App\Models\User;
use App\Models\VendorSubscription;
use App\Services\PaystackService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

// Starts a subscription purchase for a vendor, whether the vendor or their marketer is the one paying
final class SubscriptionCheckout
{
    public function __construct(
        private readonly PaystackService $paystack,
        private readonly SubscriptionPricing $pricing,
    ) {}

    // Why this vendor cannot buy right now, null when they can, renewal opens with the first reminder
    public function blockedReason(User $vendor): ?string
    {
        // Latest end date, which includes any renewal already paid for
        $endsAt = $vendor->subscriptions()->active()->max('expires_at');
        $opensAt = now()->addDays(max(config('subscription.reminder_days')));

        return $endsAt && $opensAt->lt($endsAt)
            ? "This vendor's subscription is active until " . Carbon::parse($endsAt)->format('M d, Y') . '. It can be renewed in the last ' . max(config('subscription.reminder_days')) . ' days.'
            : null;
    }

    // Saves a pending subscription and returns the Paystack page the buyer should be sent to
    public function start(
        User $vendor,
        PaymentPlan $plan,
        int $months,
        string $payerEmail,
        string $callbackUrl,
        array $metadata = [],
    ): string {
        if ($reason = $this->blockedReason($vendor)) {
            throw new SubscriptionCheckoutFailed($reason);
        }

        $quote = $this->pricing->quote($plan, $months);

        try {
            return DB::transaction(function () use ($vendor, $plan, $quote, $payerEmail, $callbackUrl, $metadata) {
                $subscription = VendorSubscription::create([
                    'user_id' => $vendor->id,
                    'payment_plan_id' => $plan->id,
                    'billing_cycle' => 'monthly',
                    'months' => $quote->months,
                    'amount' => $quote->total,
                    'subtotal' => $quote->subtotal,
                    'vat_amount' => $quote->vatAmount,
                    'vat_rate' => $quote->vatRate,
                    'status' => 'pending',
                    'payment_method' => 'paystack',
                ]);

                $result = $this->paystack->initializeTransaction([
                    'amount' => $quote->subtotalKobo(), // base amount, VAT is added at initialization
                    'email' => $payerEmail,
                    'reference' => $this->paystack->generateReference(),
                    'currency' => 'NGN',
                    'callback_url' => $callbackUrl,
                    'metadata' => $metadata + [
                        'subscription_id' => $subscription->id,
                        'plan_name' => $plan->name,
                        'vendor_id' => $vendor->id,
                        'vendor_name' => $vendor->first_name . ' ' . $vendor->last_name,
                        'billing_cycle' => 'monthly',
                        'months' => $quote->months,
                        'subtotal' => $quote->subtotal,
                        'vat_amount' => $quote->vatAmount,
                        'vat_rate' => $quote->vatRate,
                        'total_amount' => $quote->total,
                    ],
                ]);

                if (! $result['success']) {
                    throw new SubscriptionCheckoutFailed($result['message'] ?? 'Payment could not be started.');
                }

                $subscription->update(['payment_reference' => $result['reference']]);

                return $result['authorization_url'];
            });
        } catch (SubscriptionCheckoutFailed $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Subscription checkout failed: ' . $e->getMessage(), ['vendor_id' => $vendor->id]);

            throw new SubscriptionCheckoutFailed('Payment could not be started. Please try again.', previous: $e);
        }
    }
}
