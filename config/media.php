<?php

return [
    'default_driver' => env('MEDIA_DEFAULT_DRIVER', 'media-library'),

    'memory_limit' => env('MEDIA_MEMORY_LIMIT', '512M'),
    'max_execution_time' => env('MEDIA_MAX_EXECUTION_TIME', '600'),
    'time_logger_enable' => env('MEDIA_TIME_LOGGER_ENABLE', false),

    'mime_types' => [
        'documents' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/plain',
            'application/rtf',
        ]
    ],

    'drivers' => [
        'media-library' => [
            'conversions' => [
                'thumbnail' => [
                    'width' => 368,
                    'height' => 232,
                ],
                'small_thumbnail' => [
                    'width' => 160,
                    'height' => 100,
                ],
                'medium_thumbnail' => [
                    'width' => 640,
                    'height' => 400,
                ],
                'large_thumbnail' => [
                    'width' => 1024,
                    'height' => 640,
                ],
            ],
        ],
    ],

    'cleaners' => [
        'random-pixel' => [
            'enable' => env('MEDIA_CLEANER_RANDOM_PIXEL_ENABLE', true),
        ],
        'exif-data' => [
            'enable' => env('MEDIA_CLEANER_EXIF_DATA_ENABLE', true),
        ],
        'svg' => [
            'enable' => env('MEDIA_CLEANER_SVG_ENABLE', true),
        ],
    ]
];
