<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{

    public function up()
    {
        DB::table('bpms_workflows')->whereNull('distribution_plan')
            ->update([
                'distribution_plan' => '{
    "hours": {
        "friday": {
            "end": null,
            "start": null
        },
        "monday": {
            "end": "17",
            "start": "9",
            "status": "1"
        },
        "sunday": {
            "end": "17",
            "start": "9",
            "status": "1"
        },
        "tuesday": {
            "end": "17",
            "start": "9",
            "status": "1"
        },
        "saturday": {
            "end": "17",
            "start": "9",
            "status": "1"
        },
        "thursday": {
            "end": "14",
            "start": "9",
            "status": "1"
        },
        "wednesday": {
            "end": "17",
            "start": "9",
            "status": "1"
        }
    },
    "algorithm_1": "most_idle_employee",
    "algorithm_2": "random",
    "owner_candidates": [
        "21"
    ],
    "propagation_delay": "1",
    "redistribution_per_hour": "48"
}',
            ]);
    }

    public function down()
    {
    }
};
