<?php

declare(strict_types=1);

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('core_settings', function (Blueprint $table) {
            Setting::query()->updateOrCreate([
                'key' => 'hook_file_expire_days',
            ], [
                'module' => 'cms',
                'type' => SettingType::Number,
                'hidden' => 0,
                'title' => 'مدت زمان کش بودن فایل هوک (روز)',
                'value' => 14,
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('core_settings', function (Blueprint $table) {
            Setting::query()
                ->where('key', '=', 'hook_file_expire_days')
                ->delete();
        });
    }
};
