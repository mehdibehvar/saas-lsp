<?php

namespace App\Modules\Marketing\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SeoSettingsSeeder extends Seeder
{
    public function run()
    {
        Cache::forget('settings.all:' . App::getLocale());

        Setting::query()->firstOrCreate(['key' => 'client_cache_driver'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Select,
            'payload' => ['is_ltr' => 1],
            'title' => 'درایور کش',
            'options' => ['redis' => 'redis', 'filecache' => 'filecache'],
            'value' => 'redis',
        ]);

        Setting::query()->firstOrCreate(['key' => 'client_cache_request_setting'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش تنظیمات کلاینت',
            'options' => [true, false],
            'value' => true,
        ]);

        Setting::query()->firstOrCreate(['key' => 'client_cache_request_cms'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش درخواست‌های CMS',
            'value' => true,
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_cache_request_lms'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش درخواست‌های LMS',
            'value' => true,
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_cache_request_hlms'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش درخواست‌های HLMS',
            'value' => true,
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_cache_request_shop'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش درخواست‌های Shop',
            'value' => true,
        ]);

        Setting::query()->firstOrCreate(['key' => 'client_cache_revalidation_time'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Number,
            'title' => 'مدت زمان اعتبار کش به دقیقه',
            'value' => 60,
        ]);

        Setting::query()->firstOrCreate(['key' => 'client_cache_active_for_logged_in_user'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش برای کاربرهای لاگین شده',
            'value' => false,
        ]);
    }
}
