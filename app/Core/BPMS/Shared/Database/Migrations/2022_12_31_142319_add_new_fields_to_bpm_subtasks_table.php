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
        Schema::table('bpms_subtasks', function (Blueprint $table) {
            $table->renameColumn('owner_id', 'creator_id');
            $table->dropColumn('is_done');
            $table->dropColumn('next_workflow_state');
            $table->json('meta')->after('next_action_date')->nullable();
            $table->dropColumn('deadline');
            $table->dropColumn('satisfaction_rate');  // add satisfaction_rate to meta
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bpm_subtasks', function (Blueprint $table) {
            $table->renameColumn('creator_id', 'owner_id');
            $table->boolean('is_done')->nullable();
            $table->unsignedBigInteger('next_workflow_state')->nullable();
            $table->dropColumn('meta');
            $table->dateTime('deadline')->nullable();
            $table->unsignedTinyInteger('satisfaction_rate')->nullable();
        });
    }
};
