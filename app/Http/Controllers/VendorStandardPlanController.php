<?php

namespace App\Http\Controllers;

use App\Exceptions\SubscriptionCheckoutFailed;
use App\Http\Requests\Subscription\ChooseLengthRequest;
use App\Services\Subscription\SubscriptionCheckout;
use App\Services\Subscription\SubscriptionPricing;
use Illuminate\Http\Request;

class VendorStandardPlanController extends Controller
{
    public function __construct(
        private readonly SubscriptionPricing $pricing,
        private readonly SubscriptionCheckout $checkout,
    ) {}

    // Subscription lengths the vendor can buy for themselves
    public function index(Request $request)
    {
        $plan = $this->pricing->plan();

        return view('vendor.standard-plan.index', [
            'plan' => $plan,
            'options' => $this->pricing->options($plan),
            'subscription' => $request->user()->activeSubscription,
            'canRenew' => $this->checkout->blockedReason($request->user()) === null,
        ]);
    }

    // Price breakdown for the chosen length before paying
    public function checkout(ChooseLengthRequest $request)
    {
        if ($reason = $this->checkout->blockedReason($request->user())) {
            return redirect()->route('vendor.standard-plan.index')->with('error', $reason);
        }

        $plan = $this->pricing->plan();

        return view('vendor.standard-plan.checkout', [
            'plan' => $plan,
            'quote' => $this->pricing->quote($plan, $request->months()),
        ]);
    }

    // Sends the vendor to Paystack, the existing payment callback activates the subscription
    public function pay(ChooseLengthRequest $request)
    {
        $user = $request->user();

        try {
            $paymentUrl = $this->checkout->start(
                vendor: $user,
                plan: $this->pricing->plan(),
                months: $request->months(),
                payerEmail: $user->email,
                callbackUrl: route('payment.callback'),
                metadata: ['user_id' => $user->id, 'cancel_action' => route('vendor.standard-plan.index')],
            );
        } catch (SubscriptionCheckoutFailed $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->away($paymentUrl);
    }
}
