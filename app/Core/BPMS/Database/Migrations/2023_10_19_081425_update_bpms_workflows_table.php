<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->dropUnique('bpms_workflows_name_en_unique');

            $table->boolean('active')->default(1)
                ->nullable()->after('merge_finals_in_one_column');
            $table->unique(['name_en', 'active'], 'bpms_workflows_name_en_active_unique');
        });
    }

    public function down()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->dropUnique('bpms_workflows_name_en_active_unique');
            $table->dropColumn('active');

            $table->unique('name_en', 'bpms_workflows_name_en_unique');
        });
    }
};
