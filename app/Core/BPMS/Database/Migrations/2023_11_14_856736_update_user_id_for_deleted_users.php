<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        DB::update('
            UPDATE bpms_tasks set user_id = null
                WHERE user_id is NOT null
                and user_id not in (SELECT id from users)
        ');
    }

    public function down()
    {
    }
};
