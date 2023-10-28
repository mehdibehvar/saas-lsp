<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::table('gamification_badges', function (Blueprint $table) {
            $table->dropColumn(['icon_code']);
            $table->renameColumn('icon_image', 'icon_url');
        });
    }

    public function down()
    {
        Schema::table('gamification_badges', function (Blueprint $table) {
            $table->renameColumn('icon_url', 'icon_image');
            $table->string('icon_code', 4096)->after('name_fa');
        });
    }
};
