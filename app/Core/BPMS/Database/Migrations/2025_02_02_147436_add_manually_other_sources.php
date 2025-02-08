<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration{
    public function up()
    {
        DB::table('bpms_task_sources')
            ->insert(
                [
                    [
                        'title' => 'ریتارگت',
                        'is_manually' => true,
                        'description' => '',
                    ],
                    [
                        'title' => 'تلگرام',
                        'is_manually' => true,
                        'description' => '',
                    ],
                    [
                        'title' => 'معرف',
                        'is_manually' => true,
                        'description' => '',
                    ],
                ]
            );
    }

    public function down()
    {
        DB::table('bpms_task_sources')
            ->whereIn('title', [
                'ریتارگت',
                'تلگرام',
                'معرف',
            ])
            ->update(
                [
                    'deleted_at' => now(),
                ]
            )
        ;
    }
};
