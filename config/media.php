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
    'default_driver'        => env('MEDIA_DEFAULT_DRIVER', 'media-library'),
    'memory_limit'          => env('MEDIA_MEMORY_LIMIT', '512M'),
    'max_execution_time'    => env('MEDIA_MAX_EXECUTION_TIME', '600'),
    'time_logger_enable'    => env('MEDIA_TIME_LOGGER_ENABLE', false),
    'clear_store_fake_time' => env('MEDIA_CLEAR_STORE_FAKE_TIME', 60), // Minutes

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
        ],
    ],

    'drivers' => [
        'media-library' => [
            'conversions' => [
                'thumbnail' => [
                    'width'  => 368,
                    'height' => 232,
                ],
                'small_thumbnail' => [
                    'width'  => 160,
                    'height' => 100,
                ],
                'medium_thumbnail' => [
                    'width'  => 640,
                    'height' => 400,
                ],
                'large_thumbnail' => [
                    'width'  => 1024,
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
    ],

    'validators' => [
        'is-uploaded-file' => [
            'enable' => env('MEDIA_VALIDATOR_IS_UPLOADED_FILE_ENABLE', true),
        ],
        'amw-scanner' => [
            'enable' => env('MEDIA_VALIDATOR_AMW_SCANNER_ENABLE', true),
        ],
        'double-extension' => [
            'enable' => env('MEDIA_VALIDATOR_DOUBLE_EXTENSION_ENABLE', true),
        ],
        'image-size' => [
            'enable' => env('MEDIA_VALIDATOR_IMAGE_SIZE_ENABLE', true),
        ],
        'magic-type' => [
            'enable' => env('MEDIA_VALIDATOR_MAGIC_TYPE_ENABLE', true),
        ],
        'generate-by-imagick' => [
            'enable' => env('MEDIA_VALIDATOR_GENERATE_BY_IMAGICK_ENABLE', true),
        ],
        'convert-to-pbm' => [
            'enable' => env('MEDIA_VALIDATOR_CONVERT_TO_PBM_ENABLE', false),
        ],
        'null-byte-in-file-name' => [
            'enable' => env('MEDIA_VALIDATOR_NULL_BYTE_IN_FILE_NAME_ENABLE', true),
        ],
    ],

    'default_replacements' => [
        'avatar'              => env('MEDIA_DEFAULT_REPLACEMENT_AVATAR', 'resources/assets/img/gravatar.jpeg'),
        'workflow_avatar'     => env('MEDIA_DEFAULT_REPLACEMENT_WORKFLOW_AVATAR', 'resources/assets/img/7l-robot-light.png'),
        'logo'                => env('MEDIA_DEFAULT_REPLACEMENT_LOGO', 'resources/assets/img/logo.svg'),
        'cover'               => env('MEDIA_DEFAULT_REPLACEMENT_COVER', 'resources/assets/img/logo.svg'),
        'default'             => env('MEDIA_DEFAULT_REPLACEMENT_DEFAULT', 'resources/assets/img/logo.svg'),
        'icon_single_color'   => env('MEDIA_DEFAULT_REPLACEMENT_ICON_SINGLE_COLOR', 'images/default-icon-single-color.png'),
        'icon_multiple_color' => env('MEDIA_DEFAULT_REPLACEMENT_ICON_MULTIPLE_COLOR', 'resources/assets/img/product-icon.svg'),
        'community_icon'      => env('MEDIA_DEFAULT_REPLACEMENT_COMMUNITY_ICON', 'resources/assets/img/logo.svg'),
        'course_banner'       => env('MEDIA_DEFAULT_REPLACEMENT_COURSE_BANNER', 'resources/assets/img/logo.svg'),
        'banner'              => env('MEDIA_DEFAULT_REPLACEMENT_BANNER', 'resources/assets/img/thumbnail.png'),
        'gallery'             => env('MEDIA_DEFAULT_REPLACEMENT_GALLERY', 'resources/assets/img/logo.svg'),
        'attachment'          => env('MEDIA_DEFAULT_REPLACEMENT_ATTACHMENT', 'resources/assets/img/logo.svg'),
        'post_thumbnail'      => env('MEDIA_DEFAULT_REPLACEMENT_POST_THUMBNAIL', 'resources/assets/img/default-thumbnail.png'),
        'shop_product_image'  => env('MEDIA_DEFAULT_REPLACEMENT_SHOP_PRODUCT_IMAGE', 'resources/assets/img/thumbnail.png'),
    ],
];
