<?php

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
    public function run()
    {
        Cache::forget('settings.all:' . App::getLocale());
        Setting::query()->firstOrCreate(['key' => 'business_type'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'نوع وبسایت',
            'options' => ['educational' => 'آموزشی', 'store' => 'فروشگاهی', 'consulting' => 'مشاوره', 'real estate' => 'املاک'],
            'value' => 'educational',
        ]);
        Setting::query()->firstOrCreate(['key' => 'site_title'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'عنوان وبسایت',
            'value' => 'یادگیری قدم به قدم برنامه نویسی با سون لرن',
        ]);
        Setting::query()->firstOrCreate(['key' => 'brand_name_fa'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'نام برند (فارسی)',
            'value' => 'سون لرن',
        ]);
        Setting::query()->firstOrCreate(['key' => 'brand_name_en'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'نام برند (انگلیسی)',
            'payload' => ['is_ltr' => 1],
            'value' => '7learn',
        ]);
        Setting::query()->firstOrCreate(['key' => 'panel_url'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'آدرس Panel',
            'payload' => ['is_ltr' => 1],
            'value' => config('app.url'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_url'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'آدرس Client',
            'payload' => ['is_ltr' => 1],
            'value' => '',
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_uploader_base_url'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'آدرس آپلودر',
            'payload' => ['is_ltr' => 1],
            'value' => config('filesystems.disks.uploader.base_url'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_statics_base_url'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'آدرس فایل های استاتیک شامل تصاویر و ...',
            'payload' => ['is_ltr' => 1],
            'value' => config('filesystems.disks.uploader.url'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'default_image_url'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::File,
            'title' => 'آدرس تصویر پیشفرض',
            'payload' => ['icon' => 'si-image'],
            'value' => Vite::asset('resources/assets/img/thumbnail.png'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'site_description'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::TextArea,
            'title' => 'توضیحات وبسایت (سئو)',
            'value' => 'سون لرن مرجع تخصصی آموزش برنامه نویسی و طراحی وب از جمله پایتون، PHP ،HTML و CSS ، جاوا اسکریپت، Ajax و وردپرس و محلی برای پاسخگویی سوالات شماست.',
        ]);
        Setting::query()->firstOrCreate(['key' => 'logo_url'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::File,
            'title' => 'لوگو کامل وبسایت',
            'payload' => ['icon' => 'si-image'],
            'value' => Vite::asset('resources/assets/img/logo.svg'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'logo_icon_url'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::File,
            'title' => 'نماد برند (بدون لوگوتایپ)',
            'value' => Vite::asset('resources/assets/img/logo-icon.svg'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'favicon_urls'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Json,
            'title' => 'آدرس favicon های وبسایت',
            'payload' => ['is_ltr' => 1],
            'description' => 'Sample: [{"rel": "icon", "href":"https://site.com/icon-60*60.png", "sizes": "60*60"},{"rel": "icon", "href":"https://site.com/icon-72*72.png", "sizes": "72*72"}]',
            'value' => json_encode([
                ['rel' => 'icon', 'sizes' => '60*60', 'href' => Vite::asset('resources/assets/img/logo-icon.svg')],
            ]),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_locale'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'زبان',
            'options' => ['fa' => 'فارسی', 'en' => 'انگلیسی', 'ar' => 'عربی'],
            'value' => 'fa',
        ]);
        Setting::query()->firstOrCreate(['key' => 'social_links'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Json,
            'title' => 'آدرس شبکه های اجتماعی',
            'payload' => ['is_ltr' => 1],
            'description' => 'Sample: {"telegram": "https://telegram.com/your-account-id", "facebook":"https://facebook.com/your-slug"}',
            'value' => json_encode(['instagram' => 'https://www.instagram.com/7learn', 'telegram' => 'https://t.me/web7Learn'])
        ]);
        Setting::query()->firstOrCreate(['key' => 'default_position'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Entity,
            'title' => 'نقش کاربری پیشفرض',
            'payload' => ['entity' => Position::class, 'method' => 'getForSelect'],
            'value' => "user",
        ]);
        Setting::query()->firstOrCreate(['key' => 'username_label'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'لیبل نام کاربری',
            'value' => "نام کاربری",
        ]);
        Setting::query()->firstOrCreate(['key' => 'password_difficulty'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'سختی رمز عبور',
            'options' => [
                '^.{6,}' => 'حداقل ۶ حرف',
                '^.{8,}' => 'حداقل ۸ حرف',
                '^(?=.*[a-z|A-Z])(?=.*[0-9]).{8,}' => 'حداقل ۸ حرف حاوی حروف و اعداد',
                '^(?=.*[a-z|A-Z])(?=.*[0-9])(?=.*[\W]).{8,}' => 'حداقل ۸ حرف حاوی حروف، اعداد و کاراکترهای خاص'
            ],
            'value' => '^.{8,}',
        ]);
        Setting::query()->firstOrCreate(['key' => 'user_login_fields'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::CheckBox,
            'title' => 'فیلدهایی که کاربر می تواند با آن لاگین کند',
            'options' => config('platform.available_user_login_fields'),
            'payload' => ['is_multiple' => 1],
            'value' => json_encode(config('platform.default_user_login_fields')),
        ]);
        Setting::query()->firstOrCreate(['key' => 'registration_fields'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::CheckBox,
            'title' => 'فیلد های فرم ثبت نام کاربر',
            'options' => config('platform.available_registration_fields'),
            'payload' => ['is_multiple' => 1],
            'value' => json_encode(config('platform.default_registration_fields')),
        ]);
        Setting::query()->firstOrCreate(['key' => 'required_registration_fields'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::CheckBox,
            'title' => 'فیلد های اجباری فرم ثبت نام کاربر',
            'options' => config('platform.available_registration_fields'),
            'payload' => ['is_multiple' => 1],
            'value' => json_encode(config('platform.default_required_registration_fields')),
        ]);
        Setting::query()->firstOrCreate(['key' => 'verification_fields'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::CheckBox,
            'title' => 'فیلد های نیازمند اعتبار سنجی',
            'options' => config('platform.available_verification_fields'),
            'payload' => ['is_multiple' => 1],
            'value' => json_encode(config('platform.default_verification_fields')),
        ]);
        Setting::query()->firstOrCreate(['key' => 'user_have_access_to_panel'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Radio,
            'title' => 'آیا کاربر عادی به پنل دسترسی داشته باشد؟',
            'options' => ['0' => 'خیر', '1' => 'بله'],
            'value' => "0",
        ]);
        Setting::query()->firstOrCreate(['key' => 'can_user_logged_in_with_password'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Radio,
            'title' => 'امکان ورود با رمز عبور',
            'options' => ['0' => 'خیر', '1' => 'بله'],
            'value' => "1",
        ]);

        Setting::query()->firstOrCreate(['key' => 'top_of_head_script'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::TextArea,
            'title' => 'اسکریپت بالای تگ head',
            'value' => ''
        ]);

        Setting::query()->firstOrCreate(['key' => 'bottom_of_head_script'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::TextArea,
            'title' => 'اسکریپت پایین تگ head',
            'value' => ''
        ]);

        Setting::query()->firstOrCreate(['key' => 'top_of_body_script'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::TextArea,
            'title' => 'اسکریپت بالا تگ body',
            'value' => ''
        ]);

        Setting::query()->firstOrCreate(['key' => 'bottom_of_body_script'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::TextArea,
            'title' => 'اسکریپت پایین تگ body',
            'value' => ''
        ]);

        Setting::query()->firstOrCreate(['key' => 'display_adviser_form'], [
            'module' => 'platform',
            'hidden' => 1,
            'type' => SettingType::Radio,
            'title' => 'نمایش فرم مشاوره',
            'options' => ['0' => 'خیر', '1' => 'بله'],
            'value' => "1",
        ]);

    }
}

