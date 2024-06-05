<?php

use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Platform\Enums\SettingType;
use App\Modules\LMS\Faculty\Enums\FacultyLevel;
use App\Modules\LMS\Faculty\Enums\Level;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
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
