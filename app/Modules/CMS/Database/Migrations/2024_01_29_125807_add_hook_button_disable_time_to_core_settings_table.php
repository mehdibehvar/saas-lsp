<?php

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('core_settings', function (Blueprint $table) {
            Setting::query()->updateOrCreate([
                'key' => 'hook_send_again_button_disable_time',
            ], [
                'module' => 'cms',
                'type'   => SettingType::Number,
                'hidden' => 0,
                'title'  => 'زمان غیر فعال بودن دکمه دانلود مجدد (ثانیه)',
                'value'  => 120,
            ]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('core_settings', function (Blueprint $table) {
            Setting::query()
                ->where('key', '=', 'hook_send_again_button_disable_time')
                ->delete()
            ;
        });
    }
};
