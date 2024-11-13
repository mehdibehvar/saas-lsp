<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->dropUnique('bpms_workflows_name_en_unique');
            $table->index('name_en', 'bpms_workflows_name_en_index');

            DB::statement(
                "ALTER TABLE `bpms_workflows` ADD `unique_name_en_md5` char(32)
                    AS (MD5(CONCAT(`name_en`, ifnull(`deleted_at` , 0)))) UNIQUE  AFTER `name_en`;"
            );
        });
    }

    public function down()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->dropColumn('unique_name_en_md5');
            $table->dropIndex('bpms_workflows_name_en_index');
            $table->unique('name_en', 'bpms_workflows_name_en_unique');
        });
    }
};
