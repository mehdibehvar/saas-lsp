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

return [
    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'telegram-bot-api' => [
        'token' => env('TELEGRAM_BOT_TOKEN', 'YOUR BOT TOKEN HERE'),
    ],

    'mailgun' => [
        'domain'   => env('MAILGUN_DOMAIN'),
        'secret'   => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme'   => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'github' => [
        'client_id'     => env('GITHUB_CLIENT_ID'),
        'client_secret' => env('GITHUB_CLIENT_SECRET'),
        'redirect'      => env('GITHUB_REDIRECT'),
    ],

    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_REDIRECT'),
    ],

    'linkedin' => [
        'client_id'     => env('LINKEDIN_CLIENT_ID'),
        'client_secret' => env('LINKEDIN_CLIENT_SECRET'),
        'redirect'      => env('LINKEDIN_REDIRECT'),
    ],

    'uploader' => [
        //        'url' => 'https://s.madamcakes.com',
        'url' => 'https://storage.7learn.com',
    ],

    'video_streaming' => [
        'provider' => env('VIDEO_STREAMING_PROVIDER', 'kavimo'),
        'api_key'  => env('VIDEO_STREAMING_API_KEY'),
        'enable'   => env('VIDEO_STREAMING_ENABLE'),
    ],

    'video_streaming_arvan' => [
        'convert_mode' => env('VIDEO_STREAMING_ARVAN_CONVERT_MODE', 'auto'),
    ],

    'sms' => [
        'provider'                   => env('SMS_PROVIDER', 'kavenegar'),
        'api_key'                    => env('SMS_API_KEY'),
        'sender'                     => env('SMS_SENDER'),
        'pattern'                    => env('SMS_VERIFICATION_CODE_PATTERN_KEY', 'verification-code'),
        'verification_code_length'   => env('SMS_VERIFICATION_CODE_LENGTH', 6),
        'check_code_command_enabled' => env('SMS_CHECK_CODE_COMMAND_ENABLED', 'production' === env('APP_ENV')),
        'variable_number_limit'      => [
            'maximum'   => env('SMS_VARIABLE_NUMBER_LIMIT_MAXIMUM', 5),
            'sms_ir'    => env('SMS_VARIABLE_NUMBER_LIMIT_SMS_IR', 5),
            'kavenegar' => env('SMS_VARIABLE_NUMBER_LIMIT_KAVENEGAR', 3),
        ],
    ],

    'shortener' => [
        'provider'            => env('LINK_SHORTENER_PROVIDER', 'zaya'),
        'api_key'             => env('LINK_SHORTENER_API_KEY'),
        'default_domain_id'   => env('LINK_SHORTENER_DEFAULT_DOMAIN_ID'),
        'default_domain_name' => env('LINK_SHORTENER_DEFAULT_DOMAIN_NAME'),
    ],
];
