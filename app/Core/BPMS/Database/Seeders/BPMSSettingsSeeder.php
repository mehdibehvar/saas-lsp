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
            ->updateOrCreate([
                'module' => 'crm',
                'sub_module' => null,
                'key' => 'crm_has_email_field',
            ], [
                'title' => 'ایمیل در فورم ایجاد تسک باشد؟',
                'type' => SettingType::Select,
                'options' => ['0' => 'خیر', '1' => 'بله'],
                'value' => '0',
                'description' => null,
            ]);
    }
}
