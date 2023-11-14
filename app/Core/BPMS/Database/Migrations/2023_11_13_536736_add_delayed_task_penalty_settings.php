<?php

namespace BPM\Database\Migrations;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Setting::query()->firstOrCreate(['key' => 'delayed_task_penalty_factor'], [
            'module' => 'crm',
            'hidden' => 0,
            'type' => SettingType::Number,
            'title' => 'ضریب جریمه تسک عقب افتاده',
            'value' => "2",
        ]);
    }

    public function down()
    {
        Setting::query()
            ->where('key', 'delayed_task_penalty_factor')
            ->delete();
    }
};
