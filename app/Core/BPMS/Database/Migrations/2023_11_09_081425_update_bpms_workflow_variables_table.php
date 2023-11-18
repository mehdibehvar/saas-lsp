<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('bpms_workflow_variables', function (Blueprint $table) {
            $table->unsignedBigInteger('state_id')->nullable()
                ->after('workflow_id');
            $table->foreign('state_id')
                ->on('bpms_workflow_states')
                ->references('id')
                ->noActionOnDelete();
        });
    }

    public function down()
    {
        Schema::table('bpms_workflow_variables', function (Blueprint $table) {
            $table->dropConstrainedForeignId('state_id');
        });
    }
};
