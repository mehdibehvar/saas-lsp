<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {

    public function up()
    {
        DB::table('core_settings')->updateOrInsert(
            ['key' => 'registration_fields'],
            [
                'module'  => 'platform',
                'hidden'  => 1,
                'type'    => SettingType::CheckBox,
                'title'   => 'فیلد های حساب کاربری',
                'options' => json_encode(config('platform.available_registration_fields')),
                'payload' => json_encode(['is_multiple' => 1]),
                'value'   => json_encode(config('platform.default_registration_fields')),
            ]
        );
    }

    public function down()
    {
        DB::table('core_settings')
            ->where('key', '=', 'registration_fields')
            ->delete();
    }
};
