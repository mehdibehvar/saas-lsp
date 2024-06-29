<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_main_brand_deletion');
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_all_non_main_brands');

        DB::unprepared('
            CREATE DEFINER = CURRENT_USER TRIGGER prevent_main_brand_deletion BEFORE DELETE ON core_brands
            FOR EACH ROW
            BEGIN
                IF OLD.is_main = 1 THEN
                    SIGNAL SQLSTATE "45000"
                    SET MESSAGE_TEXT = "Main brands cannot be deleted";
                END IF;
            END
        ');

        DB::unprepared('
            CREATE DEFINER = CURRENT_USER TRIGGER prevent_all_non_main_brands BEFORE UPDATE ON core_brands
            FOR EACH ROW
            BEGIN
                IF NEW.is_main = 0 THEN
                    IF NOT EXISTS (SELECT 1 FROM core_brands WHERE is_main = 1 AND id != NEW.id) THEN
                        SIGNAL SQLSTATE "45000"
                        SET MESSAGE_TEXT = "At least one brand must be set as main";
                    END IF;
                END IF;
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_main_brand_deletion');
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_all_non_main_brands');
        DB::unprepared('
        CREATE TRIGGER prevent_main_brand_deletion BEFORE DELETE ON core_brands
        FOR EACH ROW
        BEGIN
            IF OLD.is_main = 1 THEN
                SIGNAL SQLSTATE "45000"
                SET MESSAGE_TEXT = "Main brands cannot be deleted";
            END IF;
        END
    ');

        DB::unprepared('
    CREATE TRIGGER prevent_all_non_main_brands BEFORE UPDATE ON core_brands
    FOR EACH ROW
    BEGIN
        IF NEW.is_main = 0 THEN
            IF NOT EXISTS (SELECT 1 FROM core_brands WHERE is_main = 1 AND id != NEW.id) THEN
                SIGNAL SQLSTATE "45000"
                SET MESSAGE_TEXT = "At least one brand must be set as main";
            END IF;
        END IF;
    END
');
    }
};
