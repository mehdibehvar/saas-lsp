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
                        'title' => 'اینستا',
                        'is_manually' => true,
                        'description' => '',
                    ],
                    [
                        'title' => 'واتساپ',
                        'is_manually' => true,
                        'description' => '',
                    ],
                    [
                        'title' => 'تلفنی',
                        'is_manually' => true,
                        'description' => '',
                    ],
                    [
                        'title' => 'جلسه حضوری',
                        'is_manually' => true,
                        'description' => '',
                    ],
                    [
                        'title' => 'همایش',
                        'is_manually' => true,
                        'description' => '',
                    ],
                    [
                        'title' => 'سایت',
                        'is_manually' => true,
                        'description' => '',
                    ],
                    [
                        'title' => 'لینکدین',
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
                'اینستا',
                'واتساپ',
                'تلفنی',
                'جلسه حضوری',
                'همایش',
                'سایت',
                'لینکدین',
            ])
            ->update(
                [
                    'deleted_at' => now(),
                ]
            );
    }
};
