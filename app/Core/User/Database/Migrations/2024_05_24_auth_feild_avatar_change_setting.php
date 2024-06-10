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
        DB::statement('update core_settings SET value=REPLACE(value, "avatar", "avatar_url") WHERE core_settings.key="required_registration_fields"');
        DB::statement('update core_settings SET value=REPLACE(value, "avatar", "avatar_url") WHERE core_settings.key="registration_fields"');
        DB::statement('update core_settings SET options=REPLACE(options, "avatar", "avatar_url") WHERE core_settings.key="required_registration_fields"');
        DB::statement('update core_settings SET options=REPLACE(options, "avatar", "avatar_url") WHERE core_settings.key="registration_fields"');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('update core_settings SET value=REPLACE(value, "avatar_url", "avatar") WHERE core_settings.key="required_registration_fields"');
        DB::statement('update core_settings SET value=REPLACE(value, "avatar_url", "avatar") WHERE core_settings.key="registration_fields"');
        DB::statement('update core_settings SET options=REPLACE(options, "avatar_url", "avatar") WHERE core_settings.key="required_registration_fields"');
        DB::statement('update core_settings SET options=REPLACE(options, "avatar_url", "avatar") WHERE core_settings.key="registration_fields"');
    }
};
