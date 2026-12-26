<?php

return [

    // Who each user type is allowed to chat with
    'contacts' => [
        'admin' => ['admin', 'marketer', 'staff'],
        'marketer' => ['admin', 'marketer'],
        'staff' => ['admin', 'staff'],
    ],

    // Page layout per user type, anyone not listed gets the default
    'layouts' => ['staff' => 'layout.staff'],
    'default_layout' => 'layout.marketer',

];
