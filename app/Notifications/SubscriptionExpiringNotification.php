<?php

namespace App\Notifications;

use App\Models\VendorSubscription;
use App\Notifications\Support\NotificationPayload;
use App\Services\Subscription\SubscriptionPricing;
use Illuminate\Notifications\Messages\MailMessage;

class SubscriptionExpiringNotification extends AppNotification
{
    public function __construct(public readonly VendorSubscription $subscription) {}

    // In-app and push from the base class, plus email
    public function via(object $notifiable): array
    {
        return [...parent::via($notifiable), 'mail'];
    }

    public function payload(object $notifiable): NotificationPayload
    {
        return new NotificationPayload(
            title: 'Subscription expiring soon',
            body: "Expires on {$this->expiryDate()}. Tap to renew and pay.",
            url: route('vendor.standard-plan.index'),
            tag: "subscription-{$this->subscription->id}",
            data: ['type' => 'subscription_expiring', 'subscription_id' => $this->subscription->id],
        );
    }

    public function toMail(object $notifiable): MailMessage
    {
        $pricing = app(SubscriptionPricing::class);

        $mail = (new MailMessage)
            ->subject("Renew your Agii subscription before {$this->expiryDate()}")
            ->greeting("Hello {$notifiable->first_name},")
            ->line("Your vendor subscription expires on {$this->expiryDate()}.")
            ->line('**How to pay:** click the button below, log in, choose a plan and pay securely with Paystack. Your remaining days are kept.');

        // Current prices, VAT included
        foreach ($pricing->options($pricing->plan()) as $quote) {
            $mail->line("{$quote->label}: ₦" . number_format($quote->total, 2));
        }

        return $mail->action('Renew and pay now', route('vendor.standard-plan.index'));
    }

    private function expiryDate(): string
    {
        return $this->subscription->expires_at->format('d M Y');
    }
}
