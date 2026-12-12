<?php

return [
    // The existing account that becomes the default Super Admin
    'email' => env('SUPER_ADMIN_EMAIL', 'admin@agiing.com'),

    // Never write the password here, set it in .env or leave empty to have one generated
    'password' => env('SUPER_ADMIN_PASSWORD'),
];
