<?php

return [
    'name' => 'Payment',

    'check_payment_accessible_in_minute' => env('CHECK_PAYMENT_ACCESSIBLE_IN_MINUTE', 15),

    'payment_salt' => env('PAYMENT_SALT', 'BbGfQdiopnSRiCuWWhVaquUzfhzhnkDI')
];
