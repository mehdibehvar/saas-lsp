<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;


return new class extends Migration {
    private function getGoogleRecaptchaSettings(): array
    {
        return [
            [
                'key' => 'google_recaptcha_v3_status',
                'module'  => 'platform.services',
                'hidden'  => 1,
                'type'    => SettingType::Boolean,
                'title'   => 'وضعیت گوگل ریکپچا ورژن ۳',
                'options' => [true, false],
                'value'   => false,
            ],
            [
                'key' => '_env_google_recaptcha_v3_site_key',
                'module' => 'platform.services',
                'hidden' => 1,
                'type'   => SettingType::Text,
                'title'  => 'site key گوگل ریکپچا ورژن ۳',
                'value'  => null,
            ],
            [
                'key' => '_env_google_recaptcha_v3_secret_key',
                'module' => 'platform.services',
                'hidden' => 1,
                'type'   => SettingType::Text,
                'title'  => 'secret key گوگل ریکپچا ورژن ۳',
                'value'  => null,
            ],
        ];
    }
    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getGoogleRecaptchaSettings() as $setting) {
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
                        'value' => $setting['value'],
                        'payload' => isset($setting['payload']) ? json_encode($setting['payload']) : null,
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        foreach ($this->getGoogleRecaptchaSettings() as $setting) {
            DB::table('core_settings')
                ->where('key', $setting['key'])
                ->delete();
        }
    }
};
