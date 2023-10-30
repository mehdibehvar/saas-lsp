<?php

namespace App\Core\Platform\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ServicesSettingsSeeder extends Seeder
{
    public function run()
    {
        Cache::forget('settings.all:' . App::getLocale());

        $this->seedSMS();
        $this->seedMail();
        $this->seedSentry();
        $this->seedLinkShortener();
        $this->seedVideoStreaming();
        $this->seedClientKeys();
        $this->seedGoogleRecaptcha();
    }

    public function seedSMS(): void
    {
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
            'title' => 'کلید الگوی اعتبارسنجی پیامک',
            'value' => null,
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_sms_verification_code_length'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Number,
            'title' => 'کد اعتبارسنجی چند رقمی باشد؟',
            'value' => 4,
        ]);
    }

    public function seedMail(): void
    {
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
    }

    public function seedSentry(): void
    {
        Setting::query()->firstOrCreate(['key' => '_env_sentry_laravel_dsn'], [
            'module' => 'platform.services',

            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Text,
            'title' => 'کلید sentry',
            'value' => config('sentry.dsn'),
        ]);
    }

    public function seedLinkShortener(): void
    {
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

        Setting::query()->where('key', '=', '_env_link_shortener_default_short_domain')->delete();
        Setting::query()->firstOrCreate(['key' => 'link_shortener_default_domain'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'title' => 'دامنه پیشفرض',
            'type' => SettingType::Select,
            'options' => [],
            'value' => null,
        ]);
    }

    public function seedVideoStreaming(): void
    {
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
    }

    public function seedClientKeys(): void
    {
        $clientWebKey = Setting::query()->firstOrCreate(['key' => '_env_client_web_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت وب',
            'value' => json_encode([
                '_env_client_web_key' => Str::random(32),
                '_env_client_web_domain' => 'example.com'
            ]),
        ]);

        $clientPWAKey = Setting::query()->firstOrCreate(['key' => '_env_client_pwa_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت pwa',
            'value' => json_encode([
                '_env_client_pwa_key' => Str::random(32),
                '_env_client_pwa_domain' => 'example.com'
            ]),
        ]);

        $clientFlutterKey = Setting::query()->firstOrCreate(['key' => '_env_client_flutter_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت فلاتر',
            'value' => json_encode([
                '_env_client_flutter_key' => Str::random(32),
                '_env_client_flutter_domain' => 'example.com'
            ]),
        ]);

        $clientIOSKey = Setting::query()->firstOrCreate(['key' => '_env_client_ios_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت ios',
            'value' => json_encode([
                '_env_client_ios_key' => Str::random(32),
                '_env_client_ios_domain' => 'example.com'
            ]),
        ]);

        $clientAndroid = Setting::query()->firstOrCreate(['key' => '_env_client_android_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت اندروید',
            'value' => json_encode([
                '_env_client_android_key' => Str::random(32),
                '_env_client_android_domain' => 'example.com'
            ]),
        ]);

        $clientTvKey = Setting::query()->firstOrCreate(['key' => '_env_client_tv_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت تلوزیون',
            'value' => json_encode([
                '_env_client_tv_key' => Str::random(32),
                '_env_client_tv_domain' => 'example.com'
            ]),
        ]);

        $clientDevKey = Setting::query()->firstOrCreate(['key' => '_env_client_dev_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'payload' => ['is_ltr' => 1],
            'type' => SettingType::Json,
            'title' => 'کلید کلاینت تیم توسعه',
            'value' => json_encode([
                '_env_client_dev_key' => Str::random(32),
                '_env_client_dev_domain' => 'example.com'
            ]),
        ]);

        Cache::forever('client_keys', [
            'web' => config('clients.client_web_key'),
            'pwa' => config('clients.client_pwa_key'),
            'flutter' => config('clients.client_flutter_key'),
            'ios' => config('clients.client_ios_key'),
            'android' => config('clients.client_android_key'),
            'tv' => config('clients.client_tv_key'),
            'dev' => config('clients.client_dev_key'),
        ]);
    }

    public function seedGoogleRecaptcha(): void
    {
        Setting::query()->firstOrCreate(['key' => 'google_recaptcha_v3_status'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'type' => SettingType::Boolean,
            'title' => 'وضعیت گوگل ریکپچا ورژن ۳',
            'options' => [true, false],
            'value' => false,
        ]);
        Setting::query()->whereIn('key', ['google_recaptcha_v3_site_key', 'google_recaptcha_v3_secret_key'])->delete();
        Setting::query()->firstOrCreate(['key' => '_env_google_recaptcha_v3_site_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'site key گوگل ریکپچا ورژن ۳',
            'value' => null,
        ]);
        Setting::query()->firstOrCreate(['key' => '_env_google_recaptcha_v3_secret_key'], [
            'module' => 'platform.services',
            'hidden' => 1,
            'type' => SettingType::Text,
            'title' => 'secret key گوگل ریکپچا ورژن ۳',
            'value' => null,
        ]);
    }
}
