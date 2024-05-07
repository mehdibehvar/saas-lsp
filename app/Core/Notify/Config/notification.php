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

use App\Core\User\Entities\User;

return [
    'default_channel'       => env('NOTIFICATION_DEFAULT_CHANNEL', 'sms'),
    'chunk_size'            => env('NOTIFICATION_CHUNK_SIZE', 100),
    'last_try_time_in_hour' => env('NOTIFICATION_LAST_TRY_TIME_IN_HOUR', 24),
    'max_try_count'         => env('NOTIFICATION_MAX_TRY_COUNT', 3),
    'default_unseen_count'  => env('NOTIFICATION_DEFAULT_UNSEEN_COUNT', 100),
    'telegram_bot_token'    => env('TELEGRAM_BOT_TOKEN'),
    'sms' => [
        'url'      => '',
        'username' => '',
        'password' => '',
        'from'     => '',
    ],
    'kavenegar' => [
        'api_key' => env('KAVENEGAR_API_KEY'),
        'sender'  => env('KAVENEGAR_SENDER'),
    ],
    'variables' => [
        '#user.mobile#' => fn (User $user) => $user->mobile,
        '#user.email#' => fn (User $user) => $user->email,
        '#user.username#' => fn (User $user) => $user->username,
        '#user.slug#' => fn (User $user) => $user->slug,
        '#user.real_name#' => fn (User $user) => $user->real_name,
        '#user.display_name#' => fn (User $user) => $user->display_name,
    ],
];
