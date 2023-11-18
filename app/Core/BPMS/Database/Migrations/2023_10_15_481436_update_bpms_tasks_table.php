<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        DB::update("
            UPDATE bpms_tasks
            SET current_state_position = (SELECT id FROM `bpms_workflow_states` WHERE `id` = `bpms_tasks`.`state_id`)
            WHERE current_state_position = ''
        ");
    }

    public function down()
    {

    }
};
