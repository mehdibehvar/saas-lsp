<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    // 2025_04_07_103001_create_user_position_media_settings.php در این فایل اپدیت شده است
//    private function getNormalUserPositionSettings(): array
//    {
//        $settings = [];
//
//        $normalUserPositions = DB::table('hr_positions')
//            ->whereIn('is_hiring', false)
//            ->get();
//
//        foreach ($normalUserPositions as $normalUserPosition) {
//            $settings[] = [
//                'key' => 'media_position_mime_types_' . $normalUserPosition->id,
//                'module' => 'media',
//                'hidden' => 1,
//                'type' => SettingType::Json,
//                'title' => "نوع فایل های مجاز برای آپلود {$normalUserPosition->name_fa}",
//                'value' => config('media.user_mime_types'),
//            ];
//        }
//
//        return $settings;
//    }

    public function up(): void
    {
//        DB::transaction(function () {
//            foreach ($this->getNormalUserPositionSettings() as $setting) {
//                DB::table('core_settings')->updateOrInsert(
//                    [
//                        'module' => $setting['module'],
//                        'key' => $setting['key'],
//                        'hidden' => $setting['hidden'],
//                    ],
//                    [
//                        'type' => $setting['type']->value,
//                        'title' => $setting['title'],
//                        'value' => json_encode($setting['value']),
//                    ]
//                );
//            }
//        });
    }

    public function down(): void
    {
//        DB::transaction(function () {
//            foreach ($this->getNormalUserPositionSettings() as $setting) {
//                DB::table('core_settings')
//                    ->where('key', $setting['key'])
//                    ->delete();
//            }
//        });
    }
};
