<?php

declare(strict_types=1);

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

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        DB::table('core_settings')
            ->insert(
                [
                    [
                        'type' => SettingType::Text->value,
                        'key' => 'name',
                        'title' => 'نام برنامه',
                        'module' => 'application',
                        'value' => \setting('brand_name_fa'),
                        'hidden' => 0,
                    ],
                    [
                        'type' => SettingType::Text->value,
                        'key' => 'short_name',
                        'title' => 'نام کوتاه برنامه',
                        'module' => 'application',
                        'value' => \setting('brand_name_fa'),
                        'hidden' => 0,
                    ],
                    [
                        'type' => SettingType::TextArea->value,
                        'key' => 'description',
                        'title' => 'توضیحات اپلیکیشن',
                        'module' => 'application',
                        'value' => 'اپلیکشن '.\setting('brand_name_fa'),
                        'hidden' => 0,
                    ],
                    [
                        'type' => SettingType::Text->value,
                        'key' => 'start_url',
                        'title' => 'آدرس شروع',
                        'module' => 'application',
                        'value' => '/',
                        'hidden' => 0,
                    ],
                    [
                        'type' => SettingType::Color->value,
                        'key' => 'background_color',
                        'title' => 'رنگ پس‌زمینه',
                        'module' => 'application',
                        'value' => '#ffffff',
                        'hidden' => 0,
                    ],
                    [
                        'type' => SettingType::Color->value,
                        'key' => 'theme_color',
                        'title' => 'رنگ تم',
                        'module' => 'application',
                        'value' => '#000000',
                        'hidden' => 0,
                    ],
                    [
                        'type' => SettingType::Text->value,
                        'key' => 'scope',
                        'title' => 'محدوده',
                        'module' => 'application',
                        'value' => '/',
                        'hidden' => 0,
                    ],
                    [
                        'type' => SettingType::Text->value,
                        'key' => 'lang',
                        'title' => 'زبان',
                        'module' => 'application',
                        'value' => 'fa-IR',
                        'hidden' => 0,
                    ],
                    [
                        'type' => SettingType::File->value,
                        'key' => 'icon-192',
                        'title' => 'آیکون 192 در 192 ترنسپرنت',
                        'module' => 'application',
                        'value' => null,
                        'hidden' => 0,
                    ],
                    [
                        'type' => SettingType::File->value,
                        'key' => 'icon-192-maskable',
                        'title' => 'آیکون 192 در 192 با پس زمینه',
                        'module' => 'application',
                        'value' => null,
                        'hidden' => 0,
                    ],
                    [
                        'type' => SettingType::File->value,
                        'key' => 'icon-512',
                        'title' => 'آیکون 512 در 512 ترنسپرنت',
                        'module' => 'application',
                        'value' => null,
                        'hidden' => 0,
                    ],
                    [
                        'type' => SettingType::File->value,
                        'key' => 'icon-512-maskable',
                        'title' => 'آیکون 512 در 512 با پس زمینه',
                        'module' => 'application',
                        'value' => null,
                        'hidden' => 0,
                    ],
                ]
            );

        DB::table('core_settings')
            ->insert(
                [
                    [
                        'type' => SettingType::Select->value,
                        'key' => 'dir',
                        'title' => 'جهت متن',
                        'module' => 'application',
                        'value' => 'rtl',
                        'hidden' => 0,
                        'options' => json_encode(['rtl', 'ltr', 'auto']),
                    ],
                    [
                        'type' => SettingType::Select->value,
                        'key' => 'display',
                        'title' => 'نحوه نمایش',
                        'module' => 'application',
                        'value' => 'standalone',
                        'hidden' => 0,
                        'options' => json_encode(
                            [
                                "fullscreen",
                                "standalone",
                                "minimal-ui",
                                "browser",
                            ]
                        ),
                    ],
                    [
                        'type' => SettingType::Select->value,
                        'key' => 'orientation',
                        'title' => 'جهت صفحه',
                        'module' => 'application',
                        'value' => 'portrait',
                        'hidden' => 0,
                        'options' => json_encode(
                            [
                                "any",
                                "natural",
                                "landscape",
                                "landscape-primary",
                                "landscape-secondary",
                                "portrait",
                                "portrait-primary",
                                "portrait-secondary",
                            ]
                        ),
                    ],
                ]
            )
        ;
    }

    public function down(): void
    {
        DB::table('core_settings')
            ->whereIn(
                'key',
                [
                    'name',
                    'short_name',
                    'description',
                    'start_url',
                    'display',
                    'background_color',
                    'theme_color',
                    'orientation',
                    'scope',
                    'lang',
                    'dir',
                    'icon-192',
                    'icon-192-maskable',
                    'icon-512',
                    'icon-512-maskable',
                ]
            )
            ->delete();
    }
};
