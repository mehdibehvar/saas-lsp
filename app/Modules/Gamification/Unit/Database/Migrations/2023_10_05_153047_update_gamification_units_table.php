<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::table('gamification_units', function (Blueprint $table) {
            $table->dropColumn(['icon_code', 'access_for']);
            $table->renameColumn('icon_image', 'icon_url');
        });
    }

    public function down()
    {
        Schema::table('gamification_units', function (Blueprint $table) {
            $table->renameColumn('icon_url', 'icon_image');
            $table->string('icon_code', 4096)->nullable()->after('icon_image');
            $table->json('access_for')->nullable()
                ->comment('roles array')->after('transfer_conditions');
        });
    }
};
