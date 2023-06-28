<?php

namespace App\Core\Platform\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

class ServicesSettingsSeeder extends Seeder
{
    public function run()
    {
        Cache::forget('settings.all:' . App::getLocale());
        // SMS
        Setting::query()->firstOrCreate(['key' => 'sms_provider'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Select,
            'title' => 'سرویس دهنده پیامک',
            'options' => ['kavenegar' => 'کاوه نگار', 'sms.ir' => 'sms.ir', 'mediana' => 'مدیانا'],
            'value' => env('SMS_PROVIDER', 'kavenegar'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'sms_api_key'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Text,
            'title' => 'کلید api',
            'value' => env('SMS_API_KEY'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'sms_sender'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Text,
            'title' => 'شماره ارسال کننده',
            'value' => env('SMS_SENDER'),
        ]);

        // MAIL
        Setting::query()->firstOrCreate(['key' => 'mail_provider'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Select,
            'title' => 'سرویس دهنده ایمیل',
            'options' => ['sendinblue' => 'sendinblue', 'smtp2go' => 'smtp2go'],
            'value' => env('MAIL_PROVIDER', 'sendinblue'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'mail_host'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Text,
            'title' => 'کلید api',
            'value' => env('SMS_API_KEY'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'mail_port'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Text,
            'title' => 'پورت ایمیل',
            'value' => env('MAIL_PORT'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'mail_username'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Text,
            'title' => 'نام کاربری سرویس ایمل',
            'value' => env('MAIL_USERNAME'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'mail_password'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Text,
            'title' => 'پسورد سرویس ایمیل',
            'value' => env('MAIL_PASSWORD'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'mail_encryption'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Text,
            'title' => 'رمزنگاری ایمیل',
            'value' => env('MAIL_ENCRYPTION'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'mail_from_address'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Text,
            'title' => 'آدرس ایمیل ارسالی',
            'value' => env('MAIL_FROM_ADDRESS'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'mail_from_name'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Text,
            'title' => 'نام امیل ارسالی',
            'value' => env('MAIL_FROM_NAME'),
        ]);
        // Sentry
        Setting::query()->firstOrCreate(['key' => 'sentry_dsn'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Text,
            'title' => 'کلید sentry',
            'value' => env('SENTRY_LARAVEL_DSN'),
        ]);
        // Link Shortener
        Setting::query()->firstOrCreate(['key' => 'link_shortener_provider'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Select,
            'title' => 'سرویس دهنده کوتاه کننده لینک',
            'options' => ['zaya' => 'زایا'],
            'value' => env('LINK_SHORTENER_PROVIDER', 'zaya'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'link_shortener_api_key'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Text,
            'title' => 'کلید api',
            'value' => env('LINK_SHORTENER_API_KEY'),
        ]);
        Setting::query()->firstOrCreate(['key' => 'link_shortener_default_short_domain'], [
            'module' => 'platform',
            'sub_module' => 'services',
            'hidden' => 0,
            'type' => SettingType::Text,
            'title' => 'کلید api',
            'value' => env('LINK_SHORTENER_DEFAULT_SHORT_DOMAIN'),
        ]);
    }
}
