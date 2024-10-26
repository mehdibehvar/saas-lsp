<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_teams', function (Blueprint $table) {
            $table->unsignedBigInteger('manger_id');
            $table->foreign('manger_id')->on('hr_employees')->references('id')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_teams', function (Blueprint $table) {
            $table->dropForeign(['manger_id']);
            $table->dropColumn('manger_id');
        });
    }
};
