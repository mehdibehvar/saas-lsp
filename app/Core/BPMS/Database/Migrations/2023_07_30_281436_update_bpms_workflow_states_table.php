<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Enums\StatePosition;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        // Set default start for column position on bpms_workflow_states
        $positionValues = implode("', '", array_column(StatePosition::cases(), 'value'));
        DB::statement("
                ALTER TABLE `bpms_workflow_states` CHANGE `position` `position` ENUM('$positionValues')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'start';
            ");

        Schema::table('bpms_workflow_states', function (Blueprint $table) {
            $table->json('failure_reasons')->nullable()->after('allowed_owners');
            $table->boolean('has_success_probability')->nullable()->after('failure_reasons');
        });
    }

    public function down()
    {
        Schema::table('bpms_workflow_states', function (Blueprint $table) {
            $table->dropColumn('has_success_probability');
            $table->dropColumn('failure_reasons');
        });

        $positionValues = implode("', '", array_column(StatePosition::cases(), 'value'));
        DB::statement("
                ALTER TABLE `bpms_workflow_states` CHANGE `position` `position` ENUM('$positionValues')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }
};
