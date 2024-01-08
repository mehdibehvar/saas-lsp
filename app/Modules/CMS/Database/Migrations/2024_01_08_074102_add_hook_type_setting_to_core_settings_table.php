<?php

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('core_settings', function (Blueprint $table) {
            Setting::query()->firstOrCreate(['key' => 'cms_hook_type'], [
                'module' => 'cms',
                'hidden' => 0,
                'type' => SettingType::Select,
                'title' => 'نوع هوک',
                'options' => ['sendable' => 'ارسالی', 'showable' => 'نمایشی'],
                'value' => 'sendable',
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
            Setting::query()->where('key', 'cms_hook_type')->delete();
        });
    }
};
