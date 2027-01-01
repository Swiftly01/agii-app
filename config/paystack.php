<?php
// config/paystack.php

return [
    'public_key' => env('PAYSTACK_PUBLIC_KEY'),
    'secret_key' => env('PAYSTACK_SECRET_KEY'),
    // Mirrors "Pass fees to customers" on the Paystack dashboard, only changes what the checkout pages show
    'customer_pays_fees' => (bool) env('PAYSTACK_CUSTOMER_PAYS_FEES', true),
    'base_url' => env('PAYSTACK_BASE_URL', 'https://api.paystack.co'),
];
