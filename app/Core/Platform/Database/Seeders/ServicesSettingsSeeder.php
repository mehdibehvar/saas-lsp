<?php

namespace App\Core\Platform\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ServicesSettingsSeeder extends Seeder
{
    public function run()
    {
        Cache::forget('settings.all:' . App::getLocale());
        // SMS
        Setting::query()->firstOrCreate(['key' => '_env_sms_provider'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'سرویس دهنده پیامک',
            'options' => ['kavenegar' => 'کاوه نگار', 'sms.ir' => 'sms.ir', 'mediana' => 'مدیانا'],
            'value' => 'kavenegar',
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_sms_api_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید api پیامک',
            'value' => null,
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_sms_sender'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'شماره ارسال کننده',
            'value' => null,
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_sms_verification_code_pattern_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید اعتبارسنجی پیامک',
            'value' => null,
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_sms_verification_code_length'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Number,
            'title' => 'کد اعتیارسنجی چند رقمی باشد؟',
            'value' => 4,
        ]);

//        'host' => env('MAIL_HOST', 'smtp.mailgun.org'),
//            'port' => env('MAIL_PORT', 587),
//            'encryption' => env('MAIL_ENCRYPTION', 'tls'),
//            'username' => env('MAIL_USERNAME'),
//            'password' => env('MAIL_PASSWORD'),
        // MAIL
        Setting::query()->firstOrCreate(['key' => '_env_mail_provider'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Select,
            'title' => 'سرویس دهنده ایمیل',
            'options' => ['sendinblue' => 'sendinblue', 'smtp2go' => 'smtp2go'],
            'value' => 'sendinblue',
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_host'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'هاست mail',
            'value' => config('mail.mailers.smtp.host'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_port'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'پورت ایمیل',
            'value' => config('mail.mailers.smtp.port'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_username'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'نام کاربری سرویس ایمیل',
            'value' => config('mail.mailers.smtp.username'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_password'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'پسورد سرویس ایمیل',
            'value' => config('mail.mailers.smtp.password'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_encryption'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'رمزنگاری ایمیل',
            'value' => config('mail.mailers.smtp.encryption'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_from_address'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'آدرس ایمیل ارسالی',
            'value' => config('mail.mailers.from.address'),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_mail_from_name'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'نام ایمیل ارسالی',
            'value' => config('app.name'),
        ]);
        // Sentry
        Setting::query()->firstOrCreate(['key' => '_env_sentry_laravel_dsn'], [
            'module' => 'platform.services',

            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید sentry',
            'value' => config('sentry.dsn'),
        ]);
        // Link Shortener
        Setting::query()->firstOrCreate(['key' => '_env_link_shortener_provider'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'سرویس دهنده کوتاه کننده لینک',
            'options' => ['zaya' => 'زایا'],
            'value' => 'zaya',
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_link_shortener_api_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید api کوتاه کننده لینک',
            'value' => null,
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_link_shortener_default_short_domain'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'دامنه کوتاه شده',
            'value' => null,
        ]);
        // Video Streaming Service
        Setting::query()->firstOrCreate(['key' => '_env_video_streaming_provider'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'type' => SettingType::Select,
            'title' => 'سرویس دهنده استریم ویدیو',
            'options' => ['kavimo' => 'کاویمو', 'arvan' => 'ابر آروان'],
            'value' => 'kavimo',
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_video_streaming_api_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید api سرویس دهنده ویدیو',
            'value' => null,
        ]);

        // Client
        Setting::query()->firstOrCreate(['key' => '_env_client_web_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید کلاینت وب',
            'value' => Str::random(32),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_client_pwa_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید کلاینت pwa',
            'value' => Str::random(32),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_client_flutter_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید کلاینت فلاتر',
            'value' => Str::random(32),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_client_ios_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید کلاینت آی‌او‌اس',
            'value' => Str::random(32),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_client_android_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید کلاینت اندروید',
            'value' => Str::random(32),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_client_apple_tv_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید کلاینت اپل تی‌وی',
            'value' => Str::random(32),
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_client_android_tv_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید کلاینت تلوزیون اندروید',
            'value' => Str::random(32),
        ]);
    }
}
