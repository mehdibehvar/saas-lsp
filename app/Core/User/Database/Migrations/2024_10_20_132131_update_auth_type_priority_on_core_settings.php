<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public const KEY = 'auth_type_priority';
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

    public function down(): void
    {
            DB::table('core_settings')
                ->where('key', '=', self::KEY)
                ->delete();
    }
};
