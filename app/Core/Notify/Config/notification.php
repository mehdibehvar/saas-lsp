<?php

return [

    'sms' => [
        'url' => '',
        'username' => '',
        'password' => '',
        'from' => '',
    ],
    'kavenegar' => [
        'api_key' => env('KAVENEGAR_API_KEY'),
        'sender' => env('KAVENEGAR_SENDER'),
    ],

    'default_channel'       => env('NOTIFICATION_DEFAULT_CHANNEL', 'sms'),
    'chunk_size'            => env('NOTIFICATION_CHUNK_SIZE', 100),
    'last_try_time_in_hour' => env('NOTIFICATION_LAST_TRY_TIME_IN_HOUR'),
    'max_try_count'         => env('NOTIFICATION_MAX_TRY_COUNT'),
    'telegram_bot_token'    => env('TELEGRAM_BOT_TOKEN')

];
