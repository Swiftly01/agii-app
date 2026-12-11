<?php

return [
    // The one VAT rate for the whole platform, in percent, added on top of every payment
    'rate' => (float) env('VAT_RATE', 7.5),
];
