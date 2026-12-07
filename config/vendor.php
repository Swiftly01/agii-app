<?php

return [
    // false lets every vendor post without admin approval, true brings the approval check back
    'approval_required' => (bool) env('VENDOR_APPROVAL_REQUIRED', false),
];
