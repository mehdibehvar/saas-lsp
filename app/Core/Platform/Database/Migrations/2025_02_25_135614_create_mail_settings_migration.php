<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;


return new class extends Migration {

    private function getMailSettings(): array
    {
        return [
            [
                'key' => '_env_mail_provider',
                'module' => 'platform.services',
                'hidden' => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type' => SettingType::Select,
                'title' => 'سرویس دهنده ایمیل',
                'options' => [
                    'sendinblue' => 'sendinblue',
                    'smtp2go' => 'smtp2go',
                ],
                'value' => 'sendinblue',
            ],
            [
                'key' => '_env_mail_host',
                'module' => 'platform.services',
                'hidden' => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type' => SettingType::Text,
                'title' => 'هاست mail',
                'value' => 'config.mail.mailers.smtp.host',
            ],
            [
                'key' => '_env_mail_port',
                'module' => 'platform.services',
                'hidden' => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type' => SettingType::Text,
                'title' => 'پورت ایمیل',
                'value' => 'config.mail.mailers.smtp.port',
            ],
            [
                'key' => '_env_mail_username',
                'module' => 'platform.services',
                'hidden' => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type' => SettingType::Text,
                'title' => 'نام کاربری سرویس ایمیل',
                'value' => 'config.mail.mailers.smtp.username',
            ],
            [
                'key' => '_env_mail_password',
                'module' => 'platform.services',
                'hidden' => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type' => SettingType::Text,
                'title' => 'پسورد سرویس ایمیل',
                'value' => 'config.mail.mailers.smtp.password',
            ],
            [
                'key' => '_env_mail_encryption',
                'module' => 'platform.services',
                'hidden' => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type' => SettingType::Text,
                'title' => 'رمزنگاری ایمیل',
                'value' => 'config.mail.mailers.smtp.encryption',
            ],
            [
                'key' => '_env_mail_from_address',
                'module' => 'platform.services',
                'hidden' => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type' => SettingType::Text,
                'title' => 'آدرس ایمیل ارسالی',
                'value' => 'config.mail.mailers.from.address',
            ],
            [
                'key' => '_env_mail_from_name',
                'module' => 'platform.services',
                'hidden' => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type' => SettingType::Text,
                'title' => 'نام ایمیل ارسالی',
                'value' => 'config.app.name',
            ],
        ];
    }

    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getMailSettings() as $setting) {
                $exists = DB::table('core_settings')
                    ->where('key', $setting['key'])
                    ->exists();

                if (!$exists) {
                    DB::table('core_settings')->insert([
                        'key' => $setting['key'],
                        'module' => $setting['module'],
                        'hidden' => $setting['hidden'],
                        'type' => $setting['type']->value,
                        'title' => $setting['title'],
                        'options' => isset($setting['options']) ? json_encode($setting['options']) : null,
                        'value' => $this->processValue($setting['value']),
                        'payload' => isset($setting['payload']) ? json_encode($setting['payload']) : null,
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        foreach ($this->getMailSettings() as $setting) {
            DB::table('core_settings')
                ->where('key', $setting['key'])
                ->delete();
        }
    }

    private function processValue($value)
    {
        if (str_starts_with($value, 'config.')) {
            $configKey = substr($value, 7);
            info(config($configKey));
            return config($configKey);
        }

        return $value;
    }
};
