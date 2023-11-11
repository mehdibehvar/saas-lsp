<?php

use App\Core\Authentication\Enums\AuthProviders;

return [
    'user_module_name' => 'User',
    'user_module_name_fa' => 'کاربران',
    'authentication_method' => AuthProviders::PasswordProvider->value,
    'resumes' => [
        'demo_videos' => [
            'limit' => env('USER_RESUMES_DEMO_VIDEOS_LIMIT',4)
        ]
    ]
];
