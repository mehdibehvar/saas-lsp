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

namespace App\Core\Platform\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Vite;

class ProjectSettingsSeeder extends Seeder
{
    private const MODULE = 'platform';

    private const DEFAULT_VISIBILITY = 1;

    private const DEFAULT_TAB = [
        'title' => 'تنظیمات سایت',
        'slug'  => 'settings',
    ];

    public function run(): void
    {
        Cache::forget('settings.all:' . App::getLocale());

        $this->updateOrCreateSettings($this->getGeneralSettings());
        $this->updateOrCreateSettings($this->getAuthSettings());
        $this->updateOrCreateSettings($this->getScriptSettings());
    }

    protected function getGeneralSettings(): array
    {
        return [
            [
                'key'     => 'business_type',
                'type'    => SettingType::Select,
                'title'   => 'نوع وبسایت',
                'options' => [
                    'educational' => 'آموزشی',
                    'store'       => 'فروشگاهی',
                    'consulting'  => 'مشاوره',
                    'real estate' => 'املاک',
                ],
                'value' => 'educational',
            ],
            [
                'key'   => 'site_title',
                'type'  => SettingType::Text,
                'title' => 'عنوان وبسایت',
                'value' => 'یادگیری قدم به قدم برنامه نویسی با سون لرن',
            ],
            [
                'key'   => 'brand_name_fa',
                'type'  => SettingType::Text,
                'title' => 'نام برند (فارسی)',
                'value' => 'سون لرن',
            ],
            [
                'key'     => 'brand_name_en',
                'type'    => SettingType::Text,
                'title'   => 'نام برند (انگلیسی)',
                'payload' => [
                    'is_ltr' => 1,
                ],
                'value' => '7learn',
            ],
            [
                'key'     => 'panel_url',
                'type'    => SettingType::Text,
                'title'   => 'آدرس Panel',
                'payload' => [
                    'is_ltr' => 1,
                ],
                'value' => config('app.url'),
            ],
            [
                'key'     => 'client_url',
                'type'    => SettingType::Text,
                'title'   => 'آدرس Client',
                'payload' => [
                    'is_ltr' => 1,
                ],
                'value' => '',
            ],
            [
                'key'     => '_env_uploader_base_url',
                'type'    => SettingType::Text,
                'title'   => 'آدرس آپلودر',
                'payload' => [
                    'is_ltr' => 1,
                ],
                'value' => config('filesystems.disks.uploader.base_url'),
            ],
            [
                'key'     => '_env_statics_base_url',
                'type'    => SettingType::Text,
                'title'   => 'آدرس فایل های استاتیک شامل تصاویر و ...',
                'payload' => [
                    'is_ltr' => 1,
                ],
                'value' => config('filesystems.disks.uploader.url'),
            ],
            [
                'key'     => 'default_image_url',
                'type'    => SettingType::File,
                'title'   => 'آدرس تصویر پیشفرض',
                'payload' => [
                    'icon' => 'si-image',
                ],
                'value' => Vite::asset('resources/assets/img/thumbnail.png'),
            ],
            [
                'key'   => 'site_description',
                'type'  => SettingType::TextArea,
                'title' => 'توضیحات وبسایت (سئو)',
                'value' => 'سون لرن مرجع تخصصی آموزش برنامه نویسی و طراحی وب از جمله پایتون، PHP ،HTML و CSS ، جاوا اسکریپت، Ajax و وردپرس و محلی برای پاسخگویی سوالات شماست.',
            ],
            [
                'key'     => 'logo_url',
                'type'    => SettingType::File,
                'title'   => 'لوگو کامل وبسایت',
                'payload' => [
                    'icon' => 'si-image',
                ],
                'value' => Vite::asset('resources/assets/img/logo.svg'),
            ],
            [
                'key'   => 'logo_icon_url',
                'type'  => SettingType::File,
                'title' => 'نماد برند (بدون لوگوتایپ)',
                'value' => Vite::asset('resources/assets/img/logo-icon.svg'),
            ],
            [
                'key'     => 'favicon_urls',
                'type'    => SettingType::Json,
                'title'   => 'آدرس favicon های وبسایت',
                'payload' => [
                    'is_ltr' => 1,
                ],
                'description' => 'Sample: [{"rel": "icon", "href":"https://site.com/icon-60*60.png", "sizes": "60*60"},{"rel": "icon", "href":"https://site.com/icon-72*72.png", "sizes": "72*72"}]',
                'value'       => json_encode([
                    [
                        'rel'   => 'icon',
                        'sizes' => '60*60',
                        'href'  => Vite::asset('resources/assets/img/logo-icon.svg'),
                    ],
                ]),
            ],
            [
                'key'     => '_env_locale',
                'type'    => SettingType::Select,
                'title'   => 'زبان',
                'options' => [
                    'fa' => 'فارسی',
                    'en' => 'انگلیسی',
                    'ar' => 'عربی',
                ],
                'value' => 'fa',
            ],
            [
                'key'     => 'social_links',
                'type'    => SettingType::Json,
                'title'   => 'آدرس شبکه های اجتماعی',
                'payload' => [
                    'is_ltr' => 1,
                ],
                'description' => 'Sample: {"telegram": "https://telegram.com/your-account-id", "facebook":"https://facebook.com/your-slug"}',
                'value'       => json_encode([
                    'instagram' => 'https://www.instagram.com/7learn',
                    'telegram'  => 'https://t.me/web7Learn',
                ]),
            ],
        ];
    }

    protected function getAuthSettings(): array
    {
        return [
            [
                'key'     => 'default_position',
                'type'    => SettingType::Entity,
                'title'   => 'نقش کاربری پیشفرض',
                'payload' => [
                    'entity' => Position::class,
                    'method' => 'getForSelect',
                ],
                'value' => 'user',
                'tab'   => [
                    'title' => 'تنظیمات احراز هویت',
                    'slug'  => 'authenticate',
                ],
            ],
            [
                'key'   => 'username_label',
                'type'  => SettingType::Text,
                'title' => 'لیبل نام کاربری',
                'value' => 'نام کاربری',
                'tab'   => [
                    'title' => 'تنظیمات احراز هویت',
                    'slug'  => 'authenticate',
                ],
            ],
            [
                'key'     => 'password_difficulty',
                'type'    => SettingType::Select,
                'title'   => 'سختی رمز عبور',
                'options' => [
                    '^.{6,}'                                     => 'حداقل ۶ حرف',
                    '^.{8,}'                                     => 'حداقل ۸ حرف',
                    '^(?=.*[a-z|A-Z])(?=.*[0-9]).{8,}'           => 'حداقل ۸ حرف حاوی حروف و اعداد',
                    '^(?=.*[a-z|A-Z])(?=.*[0-9])(?=.*[\W]).{8,}' => 'حداقل ۸ حرف حاوی حروف، اعداد و کاراکترهای خاص',
                ],
                'value' => '^.{8,}',
                'tab'   => [
                    'title' => 'تنظیمات احراز هویت',
                    'slug'  => 'authenticate',
                ],
            ],
            [
                'key'     => 'user_login_fields',
                'type'    => SettingType::CheckBox,
                'title'   => 'فیلدهایی که کاربر می تواند با آن لاگین کند',
                'options' => config('platform.available_user_login_fields'),
                'payload' => [
                    'is_multiple' => 1,
                ],
                'value' => json_encode(config('platform.default_user_login_fields')),
                'tab'   => [
                    'title' => 'تنظیمات احراز هویت',
                    'slug'  => 'authenticate',
                ],
            ],
            [
                'key'     => 'registration_fields',
                'type'    => SettingType::CheckBox,
                'title'   => 'فیلد های فرم ثبت نام کاربر',
                'options' => config('platform.available_registration_fields'),
                'payload' => [
                    'is_multiple' => 1,
                ],
                'value' => json_encode(config('platform.default_registration_fields')),
                'tab'   => [
                    'title' => 'تنظیمات احراز هویت',
                    'slug'  => 'authenticate',
                ],
            ],
            [
                'key'     => 'required_registration_fields',
                'type'    => SettingType::CheckBox,
                'title'   => 'فیلد های اجباری فرم ثبت نام کاربر',
                'options' => config('platform.available_registration_fields'),
                'payload' => [
                    'is_multiple' => 1,
                ],
                'value' => json_encode(config('platform.default_required_registration_fields')),
                'tab'   => [
                    'title' => 'تنظیمات احراز هویت',
                    'slug'  => 'authenticate',
                ],
            ],
            [
                'key'     => 'verification_fields',
                'type'    => SettingType::CheckBox,
                'title'   => 'فیلد های نیازمند اعتبار سنجی',
                'options' => config('platform.available_verification_fields'),
                'payload' => [
                    'is_multiple' => 1,
                ],
                'value' => json_encode(config('platform.default_verification_fields')),
                'tab'   => [
                    'title' => 'تنظیمات احراز هویت',
                    'slug'  => 'authenticate',
                ],
            ],
            [
                'key'     => 'user_have_access_to_panel',
                'type'    => SettingType::CheckBox,
                'title'   => 'فیلد های نیازمند اعتبار سنجی',
                'options' => config('platform.available_verification_fields'),
                'payload' => [
                    'is_multiple' => 1,
                ],
                'value' => json_encode(config('platform.default_verification_fields')),
                'tab'   => [
                    'title' => 'تنظیمات احراز هویت',
                    'slug'  => 'authenticate',
                ],
            ],
            [
                'key'     => 'can_user_logged_in_with_password',
                'type'    => SettingType::Radio,
                'title'   => 'امکان ورود با رمز عبور',
                'options' => [
                    '0' => 'خیر',
                    '1' => 'بله',
                ],
                'value' => '1',
                'tab'   => [
                    'title' => 'تنظیمات احراز هویت',
                    'slug'  => 'authenticate',
                ],
            ],
        ];
    }

    protected function getScriptSettings(): array
    {
        return [
            [
                'key'   => 'top_of_head_script',
                'type'  => SettingType::TextArea,
                'title' => 'اسکریپت بالای تگ head',
                'value' => '',
                'tab'   => [
                    'title' => 'اسکریپت‌ها',
                    'slug'  => 'scripts',
                ],
            ],
            [
                'key'   => 'bottom_of_head_script',
                'type'  => SettingType::TextArea,
                'title' => 'اسکریپت پایین تگ head',
                'value' => '',
                'tab'   => [
                    'title' => 'اسکریپت‌ها',
                    'slug'  => 'scripts',
                ],
            ],
            [
                'key'   => 'top_of_body_script',
                'type'  => SettingType::TextArea,
                'title' => 'اسکریپت بالا تگ body',
                'value' => '',
                'tab'   => [
                    'title' => 'اسکریپت‌ها',
                    'slug'  => 'scripts',
                ],
            ],
            [
                'key'   => 'bottom_of_body_script',
                'type'  => SettingType::TextArea,
                'title' => 'اسکریپت پایین تگ body',
                'value' => '',
                'tab'   => [
                    'title' => 'اسکریپت‌ها',
                    'slug'  => 'scripts',
                ],
            ],
        ];
    }

    private function updateOrCreateSettings(array $settings): void
    {
        foreach ($settings as $setting) {
            Setting::query()->updateOrCreate(
                [
                    'key' => $setting['key'],
                ],
                [
                    'module'  => self::MODULE,
                    'hidden'  => $setting['hidden'] ?? self::DEFAULT_VISIBILITY,
                    'type'    => $setting['type'],
                    'title'   => $setting['title'],
                    'options' => $setting['options'] ?? null,
                    'value'   => $setting['value'],
                    'tab'     => $setting['tab'] ?? self::DEFAULT_TAB,
                ]
            );
        }
    }
}
