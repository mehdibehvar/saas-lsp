<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up()
    {
        $existRowEnabled = DB::table('core_settings')
            ->where('key', 'is_enabled_check_snappay_payments')
            ->exists();

        if (! $existRowEnabled) {
            DB::table('core_settings')
                ->insert(
                    [
                        'key' => 'is_enabled_check_snappay_payments',
                        'module' => 'salesflow',
                        'title' => 'فعالسازی بررسی پرداخت های اسنپ پی',
                        'type' => SettingType::Radio->value,
                        'options' => json_encode(['0' => 'خیر', '1' => 'بله']),
                        'value' => '0',
                    ]
                )
            ;
        }

        $existRowTime = DB::table('core_settings')
            ->where('key', 'time_check_for_snappay_payments')
            ->exists();

        if (! $existRowTime) {
            DB::table('core_settings')
                ->insert(
                    [
                        'key' => 'time_check_for_snappay_payments',
                        'module' => 'salesflow',
                        'type' => SettingType::Number->value,
                        'payload' => json_encode(['is_ltr' => 1]),
                        'title' => 'مدت زمان چک کردن پرداخت های اسنپ پی (به دقیقه)',
                        'value' => 1,
                    ]
                )
            ;
        }
    }

    public function down()
    {
        DB::table('core_settings')
            ->where('key', '=', 'is_enabled_check_snappay_payments')
            ->orWhere('key', '=', 'time_check_for_snappay_payments')
            ->delete()
        ;
    }
};
