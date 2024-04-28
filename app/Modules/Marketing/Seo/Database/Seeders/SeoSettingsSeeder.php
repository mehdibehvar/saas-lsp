<?php

namespace App\Modules\Marketing\Seo\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

class SeoSettingsSeeder extends Seeder
{
    /**
     * @return void
     */
    public function run(): void
    {
        Cache::forget('settings.all:' . App::getLocale());

        $this->seedCache();
        $this->seedStaticCache();
        $this->seedRobotsTxt();
        $this->seedSeo();
    }

    /**
     * @return void
     */
    private function seedCache(): void
    {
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

    /**
     * @return void
     */
    private function seedStaticCache(): void
    {
        Setting::query()->firstOrCreate(['key' => 'client_static_cache_driver'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Select,
            'payload' => ['is_ltr' => 1],
            'title' => 'درایور استاتیک کش',
            'options' => ['redis' => 'redis', 'filecache' => 'filecache'],
            'value' => 'filecache',
        ]);

        Setting::query()->firstOrCreate(['key' => 'client_static_cache_index_page'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش ایندکس سایت',
            'options' => [true, false],
            'value' => true,
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_static_cache_blog_page'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش ایندکس وبلاگ',
            'value' => true,
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_static_cache_single_blog'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش صفحه مقاله',
            'value' => true,
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_static_cache_single_product'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش صفحه محصول فروشگاه',
            'value' => true,
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_static_cache_single_course'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش صفحه دوره آموزشی',
            'value' => true,
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_static_cache_single_topic'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش صفحه تاپیک جامعه',
            'value' => true,
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_static_cache_list_shop_products'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش صفحه محصولات فروشگاهی',
            'value' => true,
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_static_cache_list_topics'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش صفحه لیست تاپیک‌ها',
            'value' => true,
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_static_cache_list_courses'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش صفحه لیست محصولات آموزشی',
            'value' => true,
        ]);
        Setting::query()->firstOrCreate(['key' => 'client_static_cache_list_communities'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش صفحه لیست جامعه‌ها',
            'value' => true,
        ]);

        Setting::query()->firstOrCreate(['key' => 'client_static_cache_minimal_landing'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'کش صفحه مینمال لندینگ',
            'value' => true,
        ]);

        Setting::query()->firstOrCreate(['key' => 'client_static_cache_revalidation_time'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Number,
            'title' => 'مدت زمان اعتبار استاتیک کش به دقیقه',
            'value' => 60,
        ]);

        Setting::query()->firstOrCreate(['key' => 'client_auth_index'], [
            'module' => 'platform',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'صفحه احراز هویت کلاینت',
            'value' => null,
        ]);
    }

    private function seedRobotsTxt(): void
    {
        Setting::query()->firstOrCreate(['key' => 'client_robots_txt'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::TextArea,
            'title' => 'محتوای Robots.Txt',
            'value' => null,
        ]);
    }

    public function seedSeo(): void
    {
        Setting::query()->firstOrCreate(['key' => 'seo_title_postfix'], [
            'module' => 'marketing.seo',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'پسوند عنوان سئو',
            'value' => null,
        ]);
    }
}
