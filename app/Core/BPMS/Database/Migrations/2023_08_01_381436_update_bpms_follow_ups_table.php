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
        // Remove type user_action, owner_action && add Coupon, Notice
        $types = implode("', '", array_column(FollowupType::cases(), 'value'));
        DB::statement("
                ALTER TABLE `bpms_followups` CHANGE `type` `type` ENUM('$types')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");

        // set default null for followup channel
        $channels = implode("', '", array_column(FollowupChannel::cases(), 'value'));
        DB::statement("
                ALTER TABLE `bpms_followups` CHANGE `channel` `channel` ENUM('$channels')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;
            ");
    }

    public function down()
    {
        $types = array_column(FollowupType::cases(), 'value');
        // Add user_action and owner_action to types
        $types = array_merge($types, ['user_action', 'owner_action']);
        // Remove Coupon, Notice
        $types = array_filter($types, function ($elm) {
            return $elm != FollowupType::Coupon->value || $elm != FollowupType::Notice->value;
        });
        $types = implode("', '", $types);
        DB::statement("
                ALTER TABLE `bpms_followups` CHANGE `type` `type` ENUM('$types')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");

        // set not null for followup channel
        $channels = implode("', '", array_column(FollowupChannel::cases(), 'value'));
        DB::statement("
                ALTER TABLE `bpms_followups` CHANGE `channel` `channel` ENUM('$channels')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL;
            ");
    }
};
