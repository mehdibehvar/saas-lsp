<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        DB::update("
            UPDATE `bpms_tasks`
            SET `bpms_tasks`.`current_state_position` = (
                SELECT `bpms_workflow_states`.`position` FROM `bpms_workflow_states`
                WHERE `bpms_tasks`.`state_id` = `bpms_workflow_states`.`id` LIMIT 1
            );
        ");
    }

    public function down()
    {

    }
};
