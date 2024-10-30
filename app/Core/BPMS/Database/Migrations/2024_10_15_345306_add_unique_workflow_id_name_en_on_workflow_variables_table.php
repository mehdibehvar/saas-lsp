<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bpms_workflow_variables', function (Blueprint $table) {
            $table->unique(['workflow_id', 'name_en'], 'workflow_variable_unique_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bpms_workflow_variables', function (Blueprint $table) {
            $table->dropForeign(['workflow_id']);
            $table->dropUnique('workflow_variable_unique_name');
        });
    }
};
