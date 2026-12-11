<?php

namespace App\Notifications;

use App\Models\VendorSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionExpiringNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly VendorSubscription $subscription) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $date = $this->subscription->expires_at->format('d M Y');

        return (new MailMessage)
            ->subject("Your Agii subscription expires on {$date}")
            ->greeting("Hello {$notifiable->first_name},")
            ->line("Your vendor subscription expires on {$date}.")
            ->line('Renew as soon as it expires to keep posting products.')
            ->action('View subscription plans', route('vendor.standard-plan.index'));
    }
}
