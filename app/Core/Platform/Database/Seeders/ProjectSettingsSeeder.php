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
        ]);
        Setting::query()->firstOrCreate(['key' => 'site_name'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'عنوان وبسایت',
        ]);
        Setting::query()->firstOrCreate(['key' => 'brand_name_fa'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'نام برند (فارسی)',
        ]);
        Setting::query()->firstOrCreate(['key' => 'brand_name_en'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'نام برند (انگلیسی)',
            'payload' => ['is_ltr' => 1],
        ]);
        Setting::query()->firstOrCreate(['key' => 'site_url'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'آدرس وبسایت',
            'payload' => ['is_ltr' => 1],
        ]);
        Setting::query()->firstOrCreate(['key' => 'storage_url'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'آدرس storage',
            'payload' => ['is_ltr' => 1],
        ]);
        Setting::query()->firstOrCreate(['key' => 'site_description'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::TextArea,
            'title' => 'توضیحات وبسایت (سئو)',
        ]);
        Setting::query()->firstOrCreate(['key' => 'admin_email'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'ایمیل وبسایت',
        ]);
        Setting::query()->firstOrCreate(['key' => 'logo_url'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::File,
            'title' => 'لوگو وبسایت',
            'payload' => ['icon' => 'si-image']
        ]);
        Setting::query()->firstOrCreate(['key' => 'logo_icon_url'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::File,
            'title' => 'ایکون لوگو وبسایت',
        ]);
        Setting::query()->firstOrCreate(['key' => 'favicon_urls'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Json,
            'title' => 'آدرس favicon های وبسایت',
            'payload' => ['is_ltr' => 1],
        ]);
        Setting::query()->firstOrCreate(['key' => 'language'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'زبان',
            'options' => ['persian' => 'فارسی', 'english' => 'انگلیسی', 'arabic' => 'عربی'],
        ]);
        Setting::query()->firstOrCreate(['key' => 'social_links'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Json,
            'title' => 'آدرس شبکه های اجتماعی',
            'payload' => ['is_ltr' => 1],
        ]);
        Setting::query()->firstOrCreate(['key' => 'user_login_fields'], [
            'module' => 'Platform',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'فیلدهایی که کاربر می تواند با آن لاگین کند',
            'options' => ['mobile' => 'شماره تماس', 'email' => 'ایمیل', 'username' => 'نام کاربری'],
            'payload' => ['is_multiple' => 1],
        ]);
    }
}
