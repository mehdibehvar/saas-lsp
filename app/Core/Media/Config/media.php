<?php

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
            'enable' => env('MEDIA_CLEANER_RANDOM_PIXEL_ENABLE', false),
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
            'enable' => env('MEDIA_VALIDATOR_IS_UPLOADED_FILE_ENABLE', false),
        ],
        'amw-scanner' => [
            'enable' => env('MEDIA_VALIDATOR_AMW_SCANNER_ENABLE', false),
        ],
        'double-extension' => [
            'enable' => env('MEDIA_VALIDATOR_DOUBLE_EXTENSION_ENABLE', true),
        ],
        'image-size' => [
            'enable' => env('MEDIA_VALIDATOR_IMAGE_SIZE_ENABLE', false),
        ],
        'magic-type' => [
            'enable' => env('MEDIA_VALIDATOR_MAGIC_TYPE_ENABLE', false),
        ],
        'generate-by-imagick' => [
            'enable' => env('MEDIA_VALIDATOR_GENERATE_BY_IMAGICK_ENABLE', false),
        ],
        'convert-to-pbm' => [
            'enable' => env('MEDIA_VALIDATOR_CONVERT_TO_PBM_ENABLE', false),
        ],
        'null-byte-in-file-name' => [
            'enable' => env('MEDIA_VALIDATOR_NULL_BYTE_IN_FILE_NAME_ENABLE', false),
        ],
    ],

    'employee_mime_types' => [
        // Images
        'image/jpeg',
        'image/jpg',
        'image/png',
        'image/bmp',
        'image/gif',
        'image/webp',

        // Video
        'video/mp4',
        'video/x-ms-wmv',
        'video/webm',
        'video/3gpp',
        'video/ogg',
        'video/avi',
        'video/mpeg',
        'video/x-m4v',

        // Audio
        'audio/mpeg',
        'audio/mp3',
        'audio/wav',
        'audio/x-wav',
        'audio/x-pn-wav',
        'audio/ogg',
        'audio/x-aac',
        'audio/x-m4a',
        'audio/x-ms-wma',
        'audio/x-ms-wmv',

        // Files
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/vnd.oasis.opendocument.text',
        'application/vnd.oasis.opendocument.spreadsheet',
        'application/vnd.oasis.opendocument.presentation',
        'application/vnd.oasis.opendocument.graphics',
        'application/vnd.oasis.opendocument.chart',
        'application/vnd.oasis.opendocument.formula',
        'application/vnd.oasis.opendocument.image',
        'application/vnd.oasis.opendocument.text-master',
        'application/vnd.oasis.opendocument.text-web',
        'application/vnd.oasis.opendocument.text-template',
        'application/vnd.oasis.opendocument.spreadsheet-template',
        'application/vnd.oasis.opendocument.presentation-template',
        'application/vnd.oasis.opendocument.graphics-template',
        'application/vnd.oasis.opendocument.chart-template',
        'application/vnd.oasis.opendocument.formula-template',
        'application/vnd.oasis.opendocument.image-template',
        'application/vnd.oasis.opendocument.text-master-template',
        'application/vnd.oasis.opendocument.text-web-template',

        // Archives
        'application/zip',
        'application/x-rar-compressed',
        'application/x-tar',
        'application/x-7z-compressed',
        'application/x-bzip',
        'application/x-bzip2',
        'application/x-gzip',
        'application/x-lzip',
        'application/x-rar',
        'application/x-tar',
        'application/x-tarz',
        'application/x-tgz',
        'application/x-zip',
    ],

    'user_mime_types' => [
        // Images
        'image/png',           // png
        'image/jpeg',          // jpg
        'image/jpg',           // گاهی از این هم استفاده می‌شه

        // Archives
        'application/zip',     // zip

        // Documents
        'application/pdf',     // pdf
        'text/plain',          // txt
        'text/markdown',       // md
        // (گاهی ممکنه 'text/x-markdown' هم باشه)

        // Video
        'video/mp4',           // mp4
        'video/x-matroska',    // mkv
        'video/x-msvideo',     // avi

        // Audio
        'audio/mpeg',          // mp3

        // Word (docx only)
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // docx
    ],
];