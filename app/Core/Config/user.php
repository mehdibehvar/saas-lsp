<?php

use App\Services\Authentication\Enums\AuthType;

return [
    'name' => 'User',
    'name_fa' => 'کاربران',
    'authentication_method' => AuthType::OtpBased->value,
];
