<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{

    public function up()
    {
        DB::unprepared("
            CREATE TRIGGER prevent_user_deletion BEFORE DELETE
            ON users
            FOR EACH ROW
            SIGNAL SQLSTATE '50001' SET MESSAGE_TEXT = 'You can not hard delete user! only can use soft-delete by update deleted_at field.';
        ");
    }

    public function down()
    {
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_user_deletion;');
    }
};
