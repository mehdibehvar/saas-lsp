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
        DB::statement('ALTER TABLE lms_enrollments ADD unique_user_id_entity_type_entity_id_md5 char(32)
                            AS (MD5(CONCAT(user_id, entity_type, entity_id, ifnull(deleted_at , 0)))) UNIQUE');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lms_enrollments', function (Blueprint $table) {
            $table->dropIndex('unique_user_id_entity_type_entity_id_md5');
            $table->dropColumn(['unique_user_id_entity_type_entity_id_md5']);
        });
    }
};
