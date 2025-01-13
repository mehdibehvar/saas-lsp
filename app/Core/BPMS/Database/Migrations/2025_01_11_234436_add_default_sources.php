<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration{
    public function up()
    {
        $data = [
            [
                [
                    'title' => 'فرم فرآیند در سایت',
                ],
                [
                    'description' => '',
                ],
            ],
            [
                [
                    'title' => 'فرم فرایند در سایت',
                ],
                [
                    'description' => '',
                ],
            ],
            [
                [
                    'title' => 'کد پیامکی',
                ],
                [
                    'description' => '',
                ],
            ],
            [
                [
                    'title' => 'لندینگ دوره',
                ],
                [
                    'description' => '',
                ],
            ],
            [
                [
                    'title' => 'سبد رها شده',
                ],
                [
                    'description' => '',
                ],
            ],
            [
                [
                    'title' => 'ورودی اکسل',
                ],
                [
                    'description' => '',
                ],
            ],
            [
                [
                    'title' => 'لندینگ کمپین',
                ],
                [
                    'description' => '',
                ],
            ],
            [
                [
                    'title' => 'ثبت دستی',
                ],
                [
                    'description' => '',
                ],
            ],
        ];

        foreach ($data as $value) {
            DB::table('bpms_task_sources')
                ->updateOrInsert($value[0], $value[1]);
        }
    }

    public function down()
    {
    }
};
