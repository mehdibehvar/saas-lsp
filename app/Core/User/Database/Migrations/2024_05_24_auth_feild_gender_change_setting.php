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
        DB::statement('update core_settings SET `value`=REPLACE(`value`, "sex", "gender") WHERE core_settings.key="required_registration_fields"');
        DB::statement('update core_settings SET `value`=REPLACE(`value`, "sex", "gender") WHERE core_settings.key="registration_fields"');
        DB::statement('update core_settings SET `options`=REPLACE(`options`, "sex", "gender") WHERE core_settings.key="required_registration_fields"');
        DB::statement('update core_settings SET `options`=REPLACE(`options`, "sex", "gender") WHERE core_settings.key="registration_fields"');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('update core_settings SET `value`=REPLACE(`value`, "gender", "sex") WHERE core_settings.key="required_registration_fields"');
        DB::statement('update core_settings SET `value`=REPLACE(`value`, "gender", "sex") WHERE core_settings.key="registration_fields"');
        DB::statement('update core_settings SET `options`=REPLACE(`options`, "gender", "sex") WHERE core_settings.key="required_registration_fields"');
        DB::statement('update core_settings SET `options`=REPLACE(`options`, "gender", "sex") WHERE core_settings.key="registration_fields"');
    }
};
