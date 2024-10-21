<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public const KEY = 'auth_type_priority';
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        DB::table('core_settings')->updateOrInsert(
            ['key' => self::KEY],
            [
                'module' => 'platform',
                'hidden' => 1,
                'type' => SettingType::Radio,
                'title' => 'اولویت اول نحوه ورود',
                'options' => json_encode([
                    'password' => 'رمز عبور ثابت',
                    'otp' => 'کد یکبار مصرف'
                ]),
                'value' => 'otp',
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::table('core_settings')
            ->where('key', '=', self::KEY)
            ->delete();
    }
};
