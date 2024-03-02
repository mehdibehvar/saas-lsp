<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up()
    {
        DB::table('notification_messages')
            ->truncate();
    }

    public function down()
    {
    }
};
