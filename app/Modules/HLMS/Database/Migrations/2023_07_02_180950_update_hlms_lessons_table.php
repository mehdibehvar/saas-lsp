<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::table('hlms_lessons', function (Blueprint $table) {
            $table->boolean('is_published')->default(0)->after('is_active');
        });
    }

    public function down()
    {
        Schema::table('hlms_lessons', function (Blueprint $table) {
            $table->dropColumn('is_published');
        });
    }
};
