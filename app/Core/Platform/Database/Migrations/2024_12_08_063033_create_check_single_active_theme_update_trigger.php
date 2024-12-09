<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::unprepared('
            CREATE TRIGGER check_single_active_theme_update
            BEFORE UPDATE ON core_themes
            FOR EACH ROW
            BEGIN
                IF NEW.is_active = 1 AND OLD.is_active != NEW.is_active THEN
                    IF EXISTS (SELECT 1 FROM core_themes WHERE is_active = 1 AND id != NEW.id) THEN
                        SIGNAL SQLSTATE "45000" SET MESSAGE_TEXT = "Only one theme can be active at a time!";
                    END IF;
                END IF;
            END
        ');
    }

    public function down(): void
    {
        Schema::table('core_themes', function (Blueprint $table) {
            DB::unprepared('DROP TRIGGER IF EXISTS check_single_active_theme_update');
        });
    }
};
