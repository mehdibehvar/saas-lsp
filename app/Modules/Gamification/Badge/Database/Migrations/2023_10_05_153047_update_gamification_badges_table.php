<?php

use App\Modules\Gamification\Unit\Enums\UnitType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::table('gamification_badges', function (Blueprint $table) {
            $table->dropColumn(['icon_code']);
        });
    }

    public function down()
    {
        Schema::table('gamification_badges', function (Blueprint $table) {
            $table->string('icon_code', 4096)->after('icon_image');
        });
    }
};
