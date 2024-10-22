<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private array $tabSetting = [
        'business_type' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        'site_title' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        'brand_name_fa' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        'brand_name_en' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        'panel_url' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        'client_url' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        '_env_uploader_base_url' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        '_env_statics_base_url' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        'default_image_url' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        'site_description' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        'logo_url' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        'logo_icon_url' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        'favicon_urls' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        '_env_locale' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        'social_links' => [
            'title' => 'تنظیمات سایت',
            'slug'  => 'settings',
        ],
        'default_position' => [
            'title' => 'تنظیمات احراز هویت',
            'slug'  => 'authenticate',
        ],
        'username_label' => [
            'title' => 'تنظیمات احراز هویت',
            'slug'  => 'authenticate',
        ],
        'password_difficulty' => [
            'title' => 'تنظیمات احراز هویت',
            'slug'  => 'authenticate',
        ],
        'user_login_fields' => [
            'title' => 'تنظیمات احراز هویت',
            'slug'  => 'authenticate',
        ],
        'registration_fields' => [
            'title' => 'تنظیمات احراز هویت',
            'slug'  => 'authenticate',
        ],
        'required_registration_fields' => [
            'title' => 'تنظیمات احراز هویت',
            'slug'  => 'authenticate',
        ],
        'verification_fields' => [
            'title' => 'تنظیمات احراز هویت',
            'slug'  => 'authenticate',
        ],
        'user_have_access_to_panel' => [
            'title' => 'تنظیمات احراز هویت',
            'slug'  => 'authenticate',
        ],
        'can_user_logged_in_with_password' => [
            'title' => 'تنظیمات احراز هویت',
            'slug'  => 'authenticate',
        ],
        'top_of_head_script' => [
            'title' => 'اسکریپت‌ها',
            'slug'  => 'scripts',
        ],
        'bottom_of_head_script' => [
            'title' => 'اسکریپت‌ها',
            'slug'  => 'scripts',
        ],
        'top_of_body_script' => [
            'title' => 'اسکریپت‌ها',
            'slug'  => 'scripts',
        ],
        'bottom_of_body_script' => [
            'title' => 'اسکریپت‌ها',
            'slug'  => 'scripts',
        ],
    ];
    public function up(): void
    {
        foreach ($this->tabSetting as $key => $tab) {
            DB::table('core_settings')
                ->where('key', $key)
                ->update(['tab' => json_encode($tab)]);
        }
    }

    public function down(): void
    {
        foreach ($this->tabSetting as $key => $tab) {
            DB::table('core_settings')
                ->where('key', $key)
                ->update(['tab' => null]);
        }
    }


};
