<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    private function getSmsSettings(): array
    {
        return [
            [
                'key' => '_env_sms_provider',
                'module' => 'platform.services',
                'hidden' => 1,
                'type' => SettingType::Select,
                'title' => 'سرویس دهنده پیامک',
                'options' => [
                    'kavenegar' => 'کاوه نگار',
                    'sms.ir' => 'sms.ir',
                    'mediana' => 'مدیانا',
                ],
                'value' => 'kavenegar',
            ],
            [
                'key' => '_env_sms_api_key',
                'module' => 'platform.services',
                'hidden' => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type' => SettingType::Text,
                'title' => 'کلید api پیامک',
            ],
            [
                'key' => '_env_sms_sender',
                'module' => 'platform.services',
                'hidden' => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type' => SettingType::Text,
                'title' => 'شماره ارسال کننده',
            ],
            [
                'key' => '_env_sms_verification_code_pattern_key',
                'module' => 'platform.services',
                'hidden' => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type' => SettingType::Text,
                'title' => 'کلید الگوی اعتبارسنجی پیامک',
            ],
            [
                'key' => '_env_sms_verification_code_length',
                'module' => 'platform.services',
                'hidden' => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type' => SettingType::Number,
                'title' => 'کد اعتبارسنجی چند رقمی باشد؟',
                'value' => 4,
            ],
        ];
    }
    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getSmsSettings() as $setting) {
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
                        'value' => $setting['value'] ?? null,
                        'payload' => isset($setting['payload']) ? json_encode($setting['payload']) : null,
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
       DB::transaction(function () {
           foreach ($this->getSmsSettings() as $setting) {
               DB::table('core_settings')
                   ->where('key', $setting['key'])
                   ->delete();
           }
       });
    }
};
