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
        if (Schema::hasTable('bpm_subtasks')) {
            Schema::rename('bpm_subtasks', 'bpms_subtasks');
        }

        if (Schema::hasTable('bpm_tasks')) {
            Schema::rename('bpm_tasks', 'bpms_tasks');
        }

        if (Schema::hasTable('bpm_workflows')) {
            Schema::rename('bpm_workflows', 'bpms_workflows');
        }

        if (Schema::hasTable('bpm_workflow_states')) {
            Schema::rename('bpm_workflow_states', 'bpms_workflow_states');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('bpms_subtasks')) {
            Schema::rename('bpms_subtasks', 'bpm_subtasks');
        }

        if (Schema::hasTable('bpms_tasks')) {
            Schema::rename('bpms_tasks', 'bpm_tasks');
        }

        if (Schema::hasTable('bpms_workflows')) {
            Schema::rename('bpms_workflows', 'bpm_workflows');
        }

        if (Schema::hasTable('bpms_workflow_states')) {
            Schema::rename('bpms_workflow_states', 'bpm_workflow_states');
        }
    }
};
