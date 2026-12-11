<?php

return [
    // Paystack local pricing percent, the one fee setting kept in .env
    'rate' => (float) env('PAYSTACK_FEE_RATE', 1.5),

    // Paystack's fixed local pricing: flat naira part, waived when the charge is under the threshold, whole fee capped
    'flat' => 100,
    'flat_waived_below' => 2500,
    'cap' => 2000,
];
