<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("DROP PROCEDURE IF EXISTS check_comment_or_rate;");
        DB::statement("CREATE PROCEDURE check_comment_or_rate(IN p_comment VARCHAR(255), IN p_rate INT)
            BEGIN
                IF (p_comment IS NULL OR p_comment = '') AND (p_rate IS NULL) THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'At least one of the fields (comment or rate) must have a value.';
                END IF;
            END");

        DB::statement("DROP TRIGGER IF EXISTS check_comment_or_rate_before_insert;");
        DB::statement("CREATE TRIGGER check_comment_or_rate_before_insert
            BEFORE INSERT ON lms_reviews
            FOR EACH ROW
            BEGIN
                CALL check_comment_or_rate(NEW.comment, NEW.rate);
            END");

        DB::statement("DROP TRIGGER IF EXISTS check_comment_or_rate_before_update;");
        DB::statement("CREATE TRIGGER check_comment_or_rate_before_update
            BEFORE UPDATE ON lms_reviews
            FOR EACH ROW
            BEGIN
                CALL check_comment_or_rate(NEW.comment, NEW.rate);
            END");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP TRIGGER IF EXISTS check_comment_or_rate_before_insert;");
        DB::statement("DROP TRIGGER IF EXISTS check_comment_or_rate_before_update;");
        DB::statement("DROP PROCEDURE IF EXISTS check_comment_or_rate;");
    }
};
