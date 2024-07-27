<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Enums\FollowupType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up()
    {
        DB::statement("
                ALTER TABLE `bpms_followups` CHANGE `type` `type`
                    ENUM('followup', 'refer', 'coupon', 'auto_action', 'notice', 'task_changes', 'dispatch')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }

    public function down()
    {
        DB::statement("
                ALTER TABLE `bpms_followups` CHANGE `type` `type`
                    ENUM('followup', 'refer', 'coupon', 'auto_action', 'notice', 'task_changes')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }
};
