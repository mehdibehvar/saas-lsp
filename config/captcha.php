<?php

return [
    'secret' => env('GOOGLE_RECAPTCHA_V3_SECRET_KEY'),
    'sitekey' => env('GOOGLE_RECAPTCHA_V3_SITE_KEY'),
    'options' => [
        'timeout' => 30,
    ],
];
