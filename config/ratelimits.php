<?php

return [
    'per_register_user' => env('RATE_LIMIT_PER_REGISTER_USER', 200),
    'per_user_ip' => env('RATE_LIMIT_PER_USER_IP', 50),
];