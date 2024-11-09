<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::table('gamification_badges', function (Blueprint $table) {
            $table->string('icon_url')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('gamification_badges', function (Blueprint $table) {
            $table->string('icon_url')->nullable(false)->change();
        });
    }
};
