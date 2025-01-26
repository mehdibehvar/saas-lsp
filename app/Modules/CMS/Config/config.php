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
    'name'                => 'CMS',
    'name_fa'             => 'مدیریت محتوا',
    'cms-post-route'      => 'blog/{slug}/', // single post,
    'cms-index-route'     => 'blog', // single post,
    'hook-landing-fields' => [
        'full_name' => [
            'default_value' => 'label:نام و نام خانوادگی,type:text',
            'label'         => 'نام و نام خانوادگی',
            'checked'       => true,
            'icon'          => 'si-user-circle-r',
        ],
        'mobile' => [
            'default_value' => 'label:شماره موبایل,type:text,class:ltr',
            'label'         => 'شماره موبایل',
            'checked'       => true,
            'icon'          => 'si-tablet-r',
        ],
        'email' => [
            'default_value' => 'label:ایمیل,type:text,class:ltr',
            'label'         => 'ایمیل',
            'checked'       => true,
            'icon'          => 'si-email-r',
        ],
    ],
    'allowed-hook-export-extensions' => [
        'xlsx',
    ],
    'default-hook-export-extensions' => 'xlsx',
    'hash-key'                       => env('CMS_HOOK_HASH_KEY', 'hook-a'),
    'hook-hash-min-length'           => 4,
    'cms-audio-allowed-extensions'   => ['mp3', 'm4a', 'flac', 'wav', 'wma', 'aac', 'ogg'],
    'cms-video-allowed-extensions'   => ['mp4', 'mkv', 'mov', 'wmv', 'avi', 'webm', 'flv'],
    'cms-image-allowed-extensions'   => ['jpg', 'jpeg', 'png', 'gif', 'svg', 'bmp', 'tiff'],
    'related-posts-limit'            => 5,
    'pagination'                     => [
        'series' => 20,
        'posts'  => 20,
    ],
    'hook_download_directory_cache_path' => storage_path('app/modules/hook-cache-files'),
];
