<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;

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
                'key' => 'cms_related_posts_count',
            ], [
                'module' => 'cms',
                'type' => SettingType::Number,
                'hidden' => 0,
                'title' => 'تعداد پست های مرتبط',
                'value' => 5,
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
                ->where('key', '=', 'cms_related_posts_count')
                ->delete();
        });
    }
};
