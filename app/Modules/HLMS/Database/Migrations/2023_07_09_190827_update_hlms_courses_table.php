<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('hlms_courses', function (Blueprint $table) {
            $table->json('payload')->after('is_sequential')->nullable();
        });
    }

    public function down()
    {
        Schema::table('hlms_courses', function (Blueprint $table) {
            $table->dropColumn('payload');
        });
    }
};
