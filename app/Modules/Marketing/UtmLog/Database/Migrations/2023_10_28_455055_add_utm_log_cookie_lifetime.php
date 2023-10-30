<?php

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up()
    {
        Setting::query()->firstOrCreate(['key' => 'utm_log_cookie_lifetime'], [
            'module' => 'marketing',
            'type' => SettingType::Number,
            'payload' => ['is_ltr' => 1],
            'title' => 'طول عمر کوکی utm log ( دقیقه )',
            'value' => 20160,
        ]);
    }

    public function down()
    {
        Setting::query()
            ->where('key', '=', 'utm_log_cookie_lifetime')
            ->delete();
    }
};
