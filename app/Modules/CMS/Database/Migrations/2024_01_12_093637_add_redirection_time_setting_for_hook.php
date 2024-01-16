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
        Setting::query()->updateOrCreate([
            'key' => 'hook_showable_redirection_time',
        ], [
            'module'  => 'cms',
            'type'    => SettingType::Number,
            'hidden' => 0,
            'payload' => [
                'is_ltr' => 1,
            ],
            'title' => 'زمان ریدایرکت کاربر به صفحه دانلود قلاب (ثانیه)',
            'value' => 3,
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Setting::query()
            ->where('key', '=', 'hook_showable_redirection_time')
            ->delete()
        ;
    }
};
