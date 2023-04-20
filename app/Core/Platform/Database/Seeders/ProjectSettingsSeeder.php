<?php

namespace App\Core\Platform\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Seeder;

class ProjectSettingsSeeder extends Seeder
{
    public function run()
    {
        Setting::query()->firstOrCreate(['key' => 'business_type'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'نوع وبسایت',
            'options' => ['educational' => 'آموزشی', 'store' => 'فروشگاهی', 'consulting' => 'مشاوره', 'real estate' => 'املاک'],
            'value' => 'educational',
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_app_name'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'عنوان وبسایت',
            'value' => 'یادگیری قدم به قدم برنامه نویسی با سون لرن',
        ]);
        Setting::query()->firstOrCreate(['key' => 'brand_name_fa'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'نام برند (فارسی)',
            'value' => 'سون لرن',
        ]);
        Setting::query()->firstOrCreate(['key' => 'brand_name_en'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'نام برند (انگلیسی)',
            'payload' => ['is_ltr' => 1],
            'value' => '7learn',
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_app_url'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'آدرس وبسایت',
            'payload' => ['is_ltr' => 1],
            'value' => 'http://7learn.localhost',
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_uploader_base_url'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'آدرس آپلودر',
            'payload' => ['is_ltr' => 1],
            'value' => 'https://storage.7learn.com',
        ]);
        Setting::query()->firstOrCreate(['key' => 'site_description'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::TextArea,
            'title' => 'توضیحات وبسایت (سئو)',
            'value' => 'سون لرن مرجع تخصصی آموزش برنامه نویسی و طراحی وب از جمله پایتون، PHP ،HTML و CSS ، جاوا اسکریپت، Ajax و وردپرس و محلی برای پاسخگویی سوالات شماست.',
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_from_address'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'ایمیل ادمین وبسایت',
            'value' => 'contact.7learn.com',
            'description' => 'آدرس ایمیل فرستنده ایمیل های وبسایت'
        ]);
        Setting::query()->firstOrCreate(['key' => 'logo_url'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::File,
            'title' => 'لوگو کامل وبسایت',
            'payload' => ['icon' => 'si-image'],
            'value' => app_asset_url('img/logo.svg'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'logo_icon_url'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::File,
            'title' => 'نماد برند (بدون لوگوتایپ)',
            'value' => app_asset_url('img/logo-icon.svg'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'favicon_urls'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Json,
            'title' => 'آدرس favicon های وبسایت',
            'payload' => ['is_ltr' => 1],
            'description' => 'Sample: [{"rel": "icon", "href":"https://site.com/icon-60*60.png", "sizes": "60*60"},{"rel": "icon", "href":"https://site.com/icon-72*72.png", "sizes": "72*72"}]',
            'value' => json_encode([
                                       ['rel' => 'icon', 'sizes' => '60*60', 'href' => app_asset_url('img/logo-icon.svg')],
                                   ]),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_locale'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'زبان',
            'options' => ['fa' => 'فارسی', 'en' => 'انگلیسی', 'ar' => 'عربی'],
            'value' => 'fa',
        ]);
        Setting::query()->firstOrCreate(['key' => 'social_links'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Json,
            'title' => 'آدرس شبکه های اجتماعی',
            'payload' => ['is_ltr' => 1],
            'description' => 'Sample: {"telegram": "https://telegram.com/your-account-id", "facebook":"https://facebook.com/your-slug"}',
            'value' => json_encode(['instagram' => 'https://www.instagram.com/7learn', 'telegram' => 'https://t.me/web7Learn'])
        ]);
        Setting::query()->firstOrCreate(['key' => 'user_login_fields'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'فیلدهایی که کاربر می تواند با آن لاگین کند',
            'options' => ['mobile' => 'شماره تماس', 'email' => 'ایمیل', 'username' => 'نام کاربری'],
            'payload' => ['is_multiple' => 1],
            'value' => json_encode(['mobile', 'email']),
        ]);
    }
}
