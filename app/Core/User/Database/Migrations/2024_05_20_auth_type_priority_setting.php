<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('core_settings')->updateOrInsert(
            ['key' => 'auth_type_priority'],
            [
                'module' => 'platform',
                'hidden' => 1,
                'type' => SettingType::Radio,
                'title' => 'اولویت اول نحوه ورود',
                'options' => json_encode([
                    'password' => 'رمز عبور ثابت',
                    'otp' => 'کد یکبار مصرف'
                ]),
                'value' => 'opt',
                'tab'   => json_encode(
                    [
                        'title' => 'تنظیمات احراز هویت',
                        'slug'  => 'authenticate',
                    ]
                ),
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
