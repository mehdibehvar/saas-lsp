<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {

    private function getClientKeysSettings(): array
    {
        return [
            [
                'key' => '_env_client_web_key',
                'module'  => 'platform.services',
                'hidden'  => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type'  => SettingType::Json,
                'title' => 'کلید کلاینت وب',
                'value' => json_encode([
                    '_env_client_web_key'    => Str::random(32),
                    '_env_client_web_domain' => 'example.com',
                ]),
            ],
            [
                'key' => '_env_client_pwa_key',
                'module'  => 'platform.services',
                'hidden'  => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type'  => SettingType::Json,
                'title' => 'کلید کلاینت pwa',
                'value' => json_encode([
                    '_env_client_pwa_key'    => Str::random(32),
                    '_env_client_pwa_domain' => 'example.com',
                ]),
            ],
            [
                'key' => '_env_client_flutter_key',
                'module'  => 'platform.services',
                'hidden'  => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type'  => SettingType::Json,
                'title' => 'کلید کلاینت فلاتر',
                'value' => json_encode([
                    '_env_client_flutter_key'    => Str::random(32),
                    '_env_client_flutter_domain' => 'example.com',
                ]),
            ],
            [
                'key' => '_env_client_ios_key',
                'module'  => 'platform.services',
                'hidden'  => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type'  => SettingType::Json,
                'title' => 'کلید کلاینت ios',
                'value' => json_encode([
                    '_env_client_ios_key'    => Str::random(32),
                    '_env_client_ios_domain' => 'example.com',
                ]),
            ],
            [
                'key' => '_env_client_android_key',
                'module'  => 'platform.services',
                'hidden'  => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type'  => SettingType::Json,
                'title' => 'کلید کلاینت اندروید',
                'value' => json_encode([
                    '_env_client_android_key'    => Str::random(32),
                    '_env_client_android_domain' => 'example.com',
                ]),
            ],
            [
                'key' => '_env_client_tv_key',
                'module'  => 'platform.services',
                'hidden'  => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type'  => SettingType::Json,
                'title' => 'کلید کلاینت تلوزیون',
                'value' => json_encode([
                    '_env_client_tv_key'    => Str::random(32),
                    '_env_client_tv_domain' => 'example.com',
                ]),
            ],
            [
                'key' => '_env_client_dev_key',
                'module'  => 'platform.services',
                'hidden'  => 1,
                'payload' => [
                    'is_ltr' => 1,
                ],
                'type'  => SettingType::Json,
                'title' => 'کلید کلاینت تیم توسعه',
                'value' => json_encode([
                    '_env_client_dev_key'    => Str::random(32),
                    '_env_client_dev_domain' => 'example.com',
                ]),
            ],
        ];
    }
    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getClientKeysSettings() as $setting) {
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
        foreach ($this->getClientKeysSettings() as $setting) {
            DB::table('core_settings')
                ->where('key', $setting['key'])
                ->delete();
        }
    }
};
