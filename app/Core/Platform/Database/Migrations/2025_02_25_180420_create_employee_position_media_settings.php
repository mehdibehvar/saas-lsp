<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private function getEmployeePositionSettings(): array
    {
        $settings = [];

        $employeePositions = DB::table('hr_positions')
            ->where('is_hiring', true)
            ->get();

        foreach ($employeePositions as $employeePosition) {
            $settings[] = [
                'key' => 'media_position_mime_types_' . $employeePosition->id,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => "نوع فایل های مجاز برای آپلود {$employeePosition->name_fa}",
                'value' => config('media.employee_mime_types'),
            ];
        }

        return $settings;
    }

    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getEmployeePositionSettings() as $setting) {
                DB::table('core_settings')->updateOrInsert(
                    [
                        'module' => $setting['module'],
                        'key' => $setting['key'],
                        'hidden' => $setting['hidden'],
                    ],
                    [
                        'type' => $setting['type']->value,
                        'title' => $setting['title'],
                        'value' => json_encode($setting['value']),
                    ]
                );
            }
        });
    }

    public function down(): void
    {
        DB::transaction(function () {
            foreach ($this->getEmployeePositionSettings() as $setting) {
                DB::table('core_settings')
                    ->where('key', $setting['key'])
                    ->delete();
            }
        });
    }
};
