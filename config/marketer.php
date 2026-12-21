<?php

return [

    // Share of every activated vendor subscription that is credited to the marketer who referred the vendor
    'commission_rate' => (float) env('MARKETER_COMMISSION_RATE', 20),

    // false keeps earnings building up but stops withdrawal requests, set MARKETER_WITHDRAWALS_ENABLED=true to open them
    'withdrawals_enabled' => (bool) env('MARKETER_WITHDRAWALS_ENABLED', false),

    // Timezone that decides which month a commission belongs to
    'payout_timezone' => env('MARKETER_PAYOUT_TIMEZONE', 'Africa/Lagos'),
];
