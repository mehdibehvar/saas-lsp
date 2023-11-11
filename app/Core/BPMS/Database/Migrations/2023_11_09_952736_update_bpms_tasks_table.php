<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('bpms_tasks', function (Blueprint $table) {
            $table->dropColumn('failure_reasons');
        });
    }

    public function down()
    {
        Schema::table('bpms_tasks', function (Blueprint $table) {
            $table->json('failure_reasons')->nullable()->after('priority');
        });
    }
};
