<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bpms_tasks', function (Blueprint $table) {
            $table->dropColumn('success_probability'); // must be moved to meta
            $table->dropColumn('awareness_method'); // must be moved to meta
            $table->dropColumn('failure_reason'); // moved to workflow
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bpm_tasks', function (Blueprint $table) {
            $table->unsignedTinyInteger('success_probability')->unsigned()->nullable();
            $table->unsignedInteger('awareness_method')->nullable();
            $table->string('failure_reason')->nullable();
        });
    }
};
