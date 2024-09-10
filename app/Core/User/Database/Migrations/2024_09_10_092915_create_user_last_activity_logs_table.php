<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_last_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('token_id')->constrained('personal_access_tokens');
            $table->json('user_agent');
            $table->string('ip', 20);
            $table->char('app_version', 10)->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'token_id', 'ip', 'app_version']);
        });

        DB::unprepared('
            CREATE TRIGGER prevent_update
            BEFORE UPDATE ON user_last_activity_logs
            FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE "45000" SET MESSAGE_TEXT = "Updates are not allowed on this table";
            END;
        ');

        DB::unprepared('
            CREATE TRIGGER prevent_delete
            BEFORE DELETE ON user_last_activity_logs
            FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE "45000" SET MESSAGE_TEXT = "Deletes are not allowed on this table";
            END;
        ');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_last_activity_logs');
    }
};
