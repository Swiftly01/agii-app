<?php

use App\Services\Payments\Sources\BoostPaymentSource;
use App\Services\Payments\Sources\SpotlightPaymentSource;
use App\Services\Payments\Sources\SubscriptionPaymentSource;

return [
    // Rows per page on the admin spotlight, boost and payment lists
    'per_page' => 20,

    // A running placement ending within this many days is flagged as expiring soon
    'expiring_soon_days' => 7,

    // Every kind of payment the admin payments list reads, add a source class here to include a new one
    'payment_sources' => [
        SubscriptionPaymentSource::class,
        BoostPaymentSource::class,
        SpotlightPaymentSource::class,
    ],
];
