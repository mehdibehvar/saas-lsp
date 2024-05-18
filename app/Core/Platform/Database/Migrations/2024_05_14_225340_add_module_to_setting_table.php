<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{

    public function up()
    {
        Schema::table('core_entities_map', function ($table) {
            $table->string('module')->nullable();
        });
    }

    public function down()
    {
        Schema::table('core_entities_map', function ($table) {
            $table->dropColumn('module');
        });
    }
};
