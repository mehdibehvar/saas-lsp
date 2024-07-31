<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->boolean('fix_call_conflict')
                ->default(false)
                ->after('is_default');

            $table->dropColumn('banner_url');
        });
    }

    public function down()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->string('banner_url', 512)->nullable()->after('name_fa');

            $table->dropColumn('fix_call_conflict');
        });
    }
};
