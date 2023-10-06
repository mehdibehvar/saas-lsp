<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\TaskSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        // Add task_changes to followupType
        $types = implode("', '", array_column(FollowupType::cases(), 'value'));
        DB::statement("
                ALTER TABLE `bpms_followups` CHANGE `type` `type` ENUM('$types')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }

    public function down()
    {
        $types = array_column(FollowupType::cases(), 'value');
        // Remove task_changes from followupType
        $types = array_filter($types, function ($elm) {
            return $elm != FollowupType::TaskChanges->value;
        });
        $types = implode("', '", $types);
        DB::statement("
                ALTER TABLE `bpms_followups` CHANGE `type` `type` ENUM('$types')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }
};
