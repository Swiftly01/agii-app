<?php

return [
    // Plan type the marketer vendor subscription is sold under, its monthly_price in payment_plans is the base price
    'plan_type' => 'marketer',

    // Length in months => label shown to the buyer and discount percent off the monthly price
    'durations' => [
        1 => ['label' => '1 Month', 'discount' => 0],
        3 => ['label' => '3 Months', 'discount' => 5],
        6 => ['label' => '6 Months', 'discount' => 10],
        12 => ['label' => '1 Year', 'discount' => 20],
    ],

    // VAT rate in percent
    'vat_rate' => (float) env('SUBSCRIPTION_VAT_RATE', 7.5),

    // true takes VAT out of the price the buyer pays, false adds it on top
    'vat_inclusive' => (bool) env('SUBSCRIPTION_VAT_INCLUSIVE', true),

    // Who must hold an active subscription to post: marketer_vendors, all_vendors or none, set SUBSCRIPTION_REQUIRED_FOR in .env
    'required_for' => env('SUBSCRIPTION_REQUIRED_FOR') ?: 'marketer_vendors',

    // true hides the products of covered vendors without an active subscription from buyers, false (default) keeps them visible, set SUBSCRIPTION_HIDE_UNSUBSCRIBED_PRODUCTS in .env
    'hide_unsubscribed_products' => (bool) env('SUBSCRIPTION_HIDE_UNSUBSCRIBED_PRODUCTS', false),

    // The older Basic, Advance and Premium plans, false hides them and leaves only the plan above on sale
    'tiered_plans_enabled' => (bool) env('SUBSCRIPTION_TIERED_PLANS_ENABLED', false),
];
