<?php

return [

    'database' => [
        'type' => 'sqlite',
        'file' => __DIR__.'/../database/uploader.db',
        'migrations_path' => __DIR__.'/../database/migrations',
    ],

    'mode' => 'development',

    'authorization' => [
        'secret' => 'LSibA',
        'allowed_domains' => ['ada.7learn.com', '7learn.com'],
    ],

    'fileSystem' => [
        'path' => __DIR__.'/../s',
        'baseUrl' => 'http://ada.7learn.com/uploader/',
        'allowed_file_types' => [
            'image/png', 'image/jpeg', 'image/jpg', 'image/svg+xml',
            'application/pdf', 'application/zip', 'application/vnd.rar',
            'application/octet-stream', 'video/mp4', 'video/webm',
            'application/vnd.microsoft.portable-executable',
            'audio/ogg', 'audio/mpeg', 'audio/webm',
        ],
        'allowed_video_types' => [
            'video/mp4',
        ],
        'allowed_types' => [
            'main_video', 'answer', 'attachment', 'voice',
        ],
        'max_file_size' => '500M',
    ],

    'router' => [
        'query_param' => 'r',
        'route_file' => __DIR__.'/../routes/api.php',
    ],

    'logger' => [
        'log_file' => __DIR__.'/../app.log',
        'level' => Monolog\Logger::DEBUG,
        'error_handlers' => [],
        'fatal_handlers' => [],
    ],

    'services' => [
        \App\Services\Logger\MonoLogger::class => \App\Services\Logger\MonoLogger::class,
        \App\Services\Storage\Filesystem::class => \App\Services\Storage\Filesystem::class,
        \App\Services\Database\DB::class => \App\Services\Database\DB::class,
        \App\Services\Router\Router::class => \App\Services\Router\Router::class,
    ],

];
