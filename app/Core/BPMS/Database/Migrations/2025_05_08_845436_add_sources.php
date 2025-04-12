<?php

namespace BPM\Database\Migrations;

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Vite;

return new class () extends Migration{
    public function up()
    {
        DB::table('bpms_task_sources')
            ->insert(
                [
                    [
                        'title' => 'ایمیل',
                        'is_manually' => 1,
                        'description' => '',
                    ],
                    [
                        'title' => 'پیامک',
                        'is_manually' => 1,
                        'description' => '',
                    ]
                ]
            );
    }

    public function down()
    {
        DB::table('bpms_task_sources')
            ->whereIn('title', ['ایمیل', 'پیامک'])
            ->delete();
    }
};
