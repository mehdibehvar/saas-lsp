<?php

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Setting::query()->firstOrCreate(['key' => 'promotion_banner_bypass_routes'], [
            'module' => 'marketing',
            'type' => SettingType::Json,
            'payload' => ['is_ltr' => 1],
            'title' => 'عدم نمایش بنر پروموشن (بدون آدرس اصلی وارد کنید)',
            'value' => null,
            'description' => 'Sample: (without base url)<br>["/panel/*", "/auth/login"]'
        ]);
    }

    public function down()
    {
        Setting::query()
            ->where('key', '=', 'promotion_banner_bypass_routes')
            ->delete();
    }
};
