<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        DB::statement("
                ALTER TABLE `bpms_followups` CHANGE `type` `type`
                ENUM('followup', 'refer', 'coupon', 'auto_action', 'notice', 'task_changes', 'dispatch', 'request', 'retargeting')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }

    public function down()
    {
        DB::statement("
                ALTER TABLE `bpms_followups` CHANGE `type` `type`
                ENUM('followup', 'refer', 'coupon', 'auto_action', 'notice', 'task_changes', 'dispatch', 'request')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }
};
