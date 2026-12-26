<?php

namespace App\Services\Subscription;

use App\Models\VendorSubscription;
use App\Notifications\SubscriptionExpiringNotification;
use Illuminate\Support\Facades\DB;

// Notifies vendors whose subscription is close to expiring, once per reminder stage
class RenewalReminderSender
{
    public function send(): int
    {
        $stages = collect(config('subscription.reminder_days'))->sort()->values();
        $sent = 0;

        VendorSubscription::active()
            ->where('expires_at', '<=', now()->addDays($stages->last()))
            ->with('user')
            ->chunkById(200, function ($subscriptions) use ($stages, &$sent) {
                foreach ($subscriptions as $subscription) {
                    // Closest stage only, so a missed run never sends several emails at once
                    $stage = $stages->first(fn (int $days) => $subscription->expires_at <= now()->addDays($days));

                    // No reminder once a renewal has been paid for
                    $renewed = VendorSubscription::active()
                        ->where('user_id', $subscription->user_id)
                        ->where('expires_at', '>', $subscription->expires_at)
                        ->exists();

                    if (! $renewed && $stage !== null && $subscription->user?->email && $this->claim($subscription->id, $stage)) {
                        $subscription->user->notify(new SubscriptionExpiringNotification($subscription));
                        $sent++;
                    }
                }
            });

        return $sent;
    }

    // The unique index makes a second claim insert nothing
    private function claim(int $subscriptionId, int $days): bool
    {
        return DB::table('subscription_reminders')->insertOrIgnore([
            'vendor_subscription_id' => $subscriptionId,
            'days_before' => $days,
            'created_at' => now(),
        ]) === 1;
    }
}
