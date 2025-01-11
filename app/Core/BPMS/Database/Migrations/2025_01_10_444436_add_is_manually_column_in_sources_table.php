<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration{
    public function up()
    {
        Schema::table('bpms_task_sources', function (Blueprint $table) {
            $table->boolean('is_manually')
                ->default(false)
                ->after('description')
            ;
        });
    }

    public function down()
    {
        Schema::table('bpms_task_sources', function (Blueprint $table) {
            $table->dropColumn('is_manually');
        });
    }
};
