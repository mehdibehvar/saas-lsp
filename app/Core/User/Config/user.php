<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Core\User\Enums\AuthProviders;

return [
    'system_name'           => env('USER_SYSTEM_NAME', 'سیستم'),
    'user_module_name'      => 'User',
    'user_module_name_fa'   => 'کاربران',
    'authentication_method' => AuthProviders::PasswordProvider->value,
    'resumes'               => [
        'demo_videos' => [
            'limit' => env('USER_RESUMES_DEMO_VIDEOS_LIMIT', 4),
        ],
    ],
    'main_user_id' => 'login_as_yourself',
    'auth_token_lifetime_in_minutes' => env('AUTH_TOKEN_LIFETIME_IN_MINUTES', 60 * 24 * 30),
];
