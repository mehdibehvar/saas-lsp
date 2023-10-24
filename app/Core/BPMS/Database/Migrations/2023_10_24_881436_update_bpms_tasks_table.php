<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        DB::update("
            UPDATE `bpms_tasks`
            INNER JOIN `bpms_followups` ON
                  `bpms_followups`.`task_id`=`bpms_tasks`.`id`
                    AND `bpms_followups`.`next_state_id` IS NOT NULL
                    AND `bpms_followups`.`id` = (
                      SELECT MAX(id)
                        FROM `bpms_followups`
                        WHERE `bpms_followups`.`task_id`=`bpms_tasks`.`id`
                    )
                INNER JOIN `bpms_workflow_states` ON `bpms_workflow_states`.`id` = `bpms_followups`.`next_state_id`
            SET `bpms_tasks`.`current_state_position`=`bpms_workflow_states`.`position`
            WHERE `bpms_tasks`.`current_state_position` != `bpms_workflow_states`.`position`;
        ");
    }

    public function down()
    {

    }
};
