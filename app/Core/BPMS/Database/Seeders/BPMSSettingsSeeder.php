<?php

namespace App\Core\BPMS\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Seeder;

class BPMSSettingsSeeder extends Seeder
{
    public function run()
    {
        Setting::query()
            ->where('key', '=', 'crm_has_email_field')
            ->where('module', '=', 'crm')
            ->delete();

        // Add crm_has_email_field to crm settings
        Setting::query()
            ->updateOrCreate([
                'module' => 'bpms',
                'sub_module' => null,
                'key' => 'crm_has_email_field',
            ], [
                'title' => 'ایمیل در فورم ایجاد تسک باشد؟',
                'type' => SettingType::Select,
                'options' => json_encode(['0' => 'خیر', '1' => 'بله'], JSON_UNESCAPED_UNICODE),
                'value' => '0',
                'description' => null,
            ]);
    }
}
