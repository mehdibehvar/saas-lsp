<?php

namespace BPM\Database\Migrations;

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Vite;

return new class () extends Migration{
    public function up()
    {
        $records = [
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
        ];

        foreach ($records as $record) {
            $exists = DB::table('bpms_task_sources')
                ->where('title', $record['title'])
                ->exists();

            if (!$exists) {
                DB::table('bpms_task_sources')
                    ->insert($record);
            }
        }
    }

    public function down()
    {
    }
};
