<?php

use App\Services\Payments\Reset\Steps\BoostedProductsStep;
use App\Services\Payments\Reset\Steps\BoostSubscriptionsStep;
use App\Services\Payments\Reset\Steps\CommissionTransactionsStep;
use App\Services\Payments\Reset\Steps\HeroSpotlightsStep;
use App\Services\Payments\Reset\Steps\MarketerEarningsStep;
use App\Services\Payments\Reset\Steps\MarketerWithdrawalsStep;
use App\Services\Payments\Reset\Steps\SpotlightPaymentsStep;
use App\Services\Payments\Reset\Steps\VendorSubscriptionsStep;

return [
    // Everything payments:reset clears, in the order it runs, add a PaymentResetStep class here to clear more
    'steps' => [
        CommissionTransactionsStep::class,
        MarketerWithdrawalsStep::class,
        MarketerEarningsStep::class,
        VendorSubscriptionsStep::class,
        BoostedProductsStep::class,
        BoostSubscriptionsStep::class,
        HeroSpotlightsStep::class,
        SpotlightPaymentsStep::class,
    ],
];
