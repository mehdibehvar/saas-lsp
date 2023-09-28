<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('hlms_courses', function (Blueprint $table) {
            $table->boolean('is_sequential')->default(1)->after('status');
        });
    }

    public function down()
    {
        Schema::table('hlms_courses', function (Blueprint $table) {
            $table->dropColumn('is_sequential');
        });
    }
};
