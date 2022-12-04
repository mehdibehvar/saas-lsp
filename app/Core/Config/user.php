<?php

use App\Services\Authentication\Enums\AuthType;

return [
    'user_module_name' => 'User',
    'user_module_name_fa' => 'کاربران',
    'authentication_method' => AuthType::OtpBased->value,
    'paginate_per_page' => 10,
];
