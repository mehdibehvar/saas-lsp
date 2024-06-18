<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('core_settings')->updateOrInsert(
            ['key' => 'required_registration_fields'],
            [
                'module'  => 'platform',
                'hidden'  => 1,
                'type'    => SettingType::CheckBox,
                'title'   => 'فیلد های اجباری حساب کاربری',
                'options' => json_encode(config('platform.available_registration_fields')),
                'payload' => ['is_multiple' => 1],
                'value'   => json_encode(config('platform.default_required_registration_fields')),
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
