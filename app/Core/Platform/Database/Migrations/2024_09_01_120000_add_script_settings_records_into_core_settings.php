<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getScriptSettings() as $setting) {
                !DB::table('core_settings')->where('key', $setting['key'])->exists() && DB::table('core_settings')->insert([
                    'key'     => $setting['key'],
                    'module'  => 'platform',
                    'hidden'  => true,
                    'type'    => $setting['type'],
                    'title'   => $setting['title'],
                    'value'   => $setting['value'],
                    'options' => json_encode($setting['options'] ?? null),
                ]);
            }
        });
    }

    public function down(): void
    {
        DB::transaction(function () {
            foreach ($this->getScriptSettings() as $setting) {
                DB::table('core_settings')->where('key', $setting['key'])->delete();
            }
        });
    }

    private function getScriptSettings(): array
    {
        return [
            [
                'key'   => 'top_of_head_script',
                'type'  => SettingType::TextArea,
                'title' => 'اسکریپت بالای تگ head',
                'value' => ''
            ],
            [
                'key'   => 'bottom_of_head_script',
                'type'  => SettingType::TextArea,
                'title' => 'اسکریپت پایین تگ head',
                'value' => '',
            ],
            [
                'key'   => 'top_of_body_script',
                'type'  => SettingType::TextArea,
                'title' => 'اسکریپت بالا تگ body',
                'value' => '',
            ],
            [
                'key'   => 'bottom_of_body_script',
                'type'  => SettingType::TextArea,
                'title' => 'اسکریپت پایین تگ body',
                'value' => '',
            ],
        ];
    }
};
