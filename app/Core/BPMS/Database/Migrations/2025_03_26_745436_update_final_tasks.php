<?php

namespace BPM\Database\Migrations;

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration{
    public function up()
    {
        DB::table('bpms_tasks')
            ->join(
                'bpms_workflow_states',
                'bpms_workflow_states.id',
                '=',
                'bpms_tasks.state_id'
            )
            ->whereNull('bpms_tasks.next_followup_date')
            ->where('bpms_workflow_states.position', 'LIKE', '%final%')
            ->update(
                [
                    'bpms_tasks.next_followup_date' => DB::raw('bpms_tasks.updated_at')
                ]
            );
    }

    public function down()
    {
    }
};
