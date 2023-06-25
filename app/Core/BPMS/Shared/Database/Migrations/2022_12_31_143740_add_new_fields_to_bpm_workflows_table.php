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
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->json('failure_reason')->after('allowed_initiators')->nullable();
            $table->json('allowed_subtask_types')->after('failure_reason')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bpm_workflows', function (Blueprint $table) {
            $table->dropColumn('failure_reason');
            $table->dropColumn('allowed_subtask_types');
        });
    }
};
