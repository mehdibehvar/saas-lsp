<?php

namespace App\Core\BPMS\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Seeder;

class BPMSSettingsSeeder extends Seeder
{
    public function run()
    {
        // Add crm_has_email_field to crm settings
        Setting::query()
            ->firstOrCreate([
                'module' => 'crm',
                'sub_module' => null,
                'key' => 'crm_has_email_field',
            ], [
                'type' => SettingType::Boolean->value,
                'title' => 'ایمیل در فورم ایجاد تسک باشد یا نه',
                'value' => 1,
                'options' => null,
                'description' => null,
            ]);
    }
}
