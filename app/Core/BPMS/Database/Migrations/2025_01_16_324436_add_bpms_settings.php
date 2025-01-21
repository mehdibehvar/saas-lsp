<?php

namespace BPM\Database\Migrations;

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration{
    public function up()
    {
        // Delete this row if exists
       DB::table('core_settings')
           ->where('key', '=', 'crm_has_email_field')
           ->delete()
       ;

        DB::table('core_settings')
            ->insert(
                [
                    'module' => 'bpms',
                    'sub_module' => null,
                    'key' => 'crm_has_email_field',
                    'title' => 'ایمیل در فورم ایجاد تسک باشد؟',
                    'type' => SettingType::Select,
                    'options' => json_encode(['0' => 'خیر', '1' => 'بله'], JSON_UNESCAPED_UNICODE),
                    'value' => '0',
                    'description' => null,
                ]
            )
        ;
    }

    public function down()
    {
        DB::table('core_settings')
            ->where('key', '=', 'crm_has_email_field')
            ->delete()
        ;
    }
};
