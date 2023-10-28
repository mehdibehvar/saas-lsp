<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Enums\TaskSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
