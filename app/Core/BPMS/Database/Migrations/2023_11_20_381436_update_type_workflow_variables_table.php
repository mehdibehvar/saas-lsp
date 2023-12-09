<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        DB::statement("
                ALTER TABLE `bpms_workflow_variables` CHANGE `type` `type`
                ENUM('string', 'select', 'integer', 'float', 'boolean', 'textarea', 'file', 'datetime', 'email', 'mobile', 'url')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }

    public function down()
    {
        DB::statement("
                ALTER TABLE `bpms_workflow_variables` CHANGE `type` `type`
                ENUM('string', 'select', 'integer', 'float', 'boolean', 'textarea', 'file', 'datetime')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }
};
