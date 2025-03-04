<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    private function getManagerPositionSettings(): array
    {
        $managerMimeTypes = ['*'];

        $settings = [];

        $managerPositions = DB::table('hr_positions')
            ->whereIn('id', $this->getManagerPositionIds())
            ->get();

        foreach ($managerPositions as $managerPosition) {
            $settings[] = [
                'key' => 'media_position_mime_types_' . $managerPosition->id,
                'module' => 'media',
                'hidden' => 1,
                'type' => SettingType::Json,
                'title' => 'نوع فایل های مجاز برای آپلود مدیران',
                'value' => $managerMimeTypes,
                'payload' => null,
            ];
        }

        return $settings;
    }

    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getManagerPositionSettings() as $setting) {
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
                        'payload' => isset($setting['payload']) ? json_encode($setting['payload']) : null,
                    ]
                );
            }
        });
    }

    public function down(): void
    {
       DB::transaction(function () {
           foreach ($this->getManagerPositionSettings() as $setting) {
               DB::table('core_settings')
                   ->where('key', $setting['key'])
                   ->delete();
           }
       });
    }

    /**
     * @return int[]
     */
    public function getManagerPositionIds(): array
    {
        return [
            45, // user_manager
            44, // dev_team_lead
            42, // platform_owner
            35, // pr_manager
            33, // hr_manager
            31, // okb_manager
            29, // financial_manager
            27, // crm_manager
            23, // sales_manager
            20, // marketing_manager
            17, // hlms_educational_manager
            14, // educational_manager
            13, // support_manager
            12, // supportـmanager
            7,  // seo_manager
            3,  // content_manager
            2,  // system_admin
            1,  // manager
        ];
    }
};
