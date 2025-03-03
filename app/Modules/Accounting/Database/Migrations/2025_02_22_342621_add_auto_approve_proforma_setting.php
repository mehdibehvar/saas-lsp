<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up()
    {
        DB::table('core_settings')
            ->updateOrInsert(
                ['key' => 'auto_approve_proforma'],
                [
                    'module' => 'accounting',
                    'hidden' => 0,
                    'type' => SettingType::Radio,
                    'title' => 'تایید خودکار پیش فاکتورهای صادر شده',
                    'options' => json_encode(['0' => 'خیر', '1' => 'بله']),
                    'value' => 1,
                ]
            )
        ;
    }

    public function down()
    {
        DB::table('core_settings')
            ->where('key', '=', 'auto_approve_proforma')
            ->delete()
        ;
    }
};
