<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration{
    public function up(): void
    {
        DB::unprepared("
            CREATE TRIGGER prevent_bpms_task_sources_delete
            BEFORE DELETE ON bpms_task_sources
            FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Deleting rows from bpms_task_sources is not allowed.';
            END;
        ");
    }

    public function down(): void
    {
        DB::unprepared(
            "DROP TRIGGER IF EXISTS prevent_bpms_task_sources_delete;"
        );
    }
};
