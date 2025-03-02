<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    private function getVideoStreamingSettings(): array
    {
        return [
            [
                'key' => '_env_video_streaming_provider',
                'module' => 'platform.services',
                'hidden' => 1,
                'type' => SettingType::Select,
                'title' => 'سرویس دهنده استریم ویدیو',
                'options' => [
                    'kavimo' => 'کاویمو',
                    'arvan' => 'ابر آروان',
                ],
                'value' => 'kavimo',
                'payload' => null,
            ],
            [
                'key' => '_env_video_streaming_api_key',
                'module' => 'platform.services',
                'hidden' => 1,
                'type' => SettingType::Text,
                'title' => 'کلید api سرویس دهنده ویدیو',
                'value' => null,
                'payload' => [
                    'is_ltr' => 1,
                ],
            ],
            [
                'key' => '_env_video_streaming_enable',
                'module' => 'platform.services',
                'hidden' => 1,
                'type' => SettingType::Radio,
                'title' => 'سرویس دهنده استریم ویدیو فعال باشد؟',
                'options' => [
                    'خیر',
                    'بله',
                ],
                'value' => 0,
                'payload' => [
                    'is_ltr' => 1,
                ],
            ],
        ];
    }
    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getVideoStreamingSettings() as $setting) {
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
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        DB::transaction(function () {
            foreach ($this->getVideoStreamingSettings() as $setting) {
                DB::table('core_settings')
                    ->where('key', $setting['key'])
                    ->delete();
            }
        });
    }
};
