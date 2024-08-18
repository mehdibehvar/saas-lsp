<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up()
    {
        DB::table('core_settings')
            ->updateOrInsert(
                ['key' => 'tax_percentage'],
                [
                    'module' => 'accounting',
                    'hidden' => 0,
                    'type' => SettingType::Number,
                    'title' => 'مالیات برارزش افزوده (برحسب درصد)',
                    'value' => 9,
                ]
            )
        ;
    }

    public function down()
    {
        DB::table('core_settings')
            ->where('key', '=', 'tax_percentage')
            ->delete()
        ;
    }
};
