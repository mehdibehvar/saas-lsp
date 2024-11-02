<?php

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Vite;


return new class extends Migration {
    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getGeneralSettings() as $setting) {
                !DB::table('core_settings')->where('key', $setting['key'])->exists() && DB::table('core_settings')->insert([
                    'key'     => $setting['key'],
                    'module'  => 'platform',
                    'hidden'  => true,
                    'type'    => $setting['type'],
                    'title'   => $setting['title'],
                    'value'   => $setting['value'],
                    'options' => json_encode($setting['options'] ?? null),
                ]);
            }
        });
    }


    public function down(): void
    {
        DB::transaction(function () {
            foreach ($this->getGeneralSettings() as $setting) {
                DB::table('core_settings')->where('key', $setting['key'])->delete();
            }
        });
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
};
