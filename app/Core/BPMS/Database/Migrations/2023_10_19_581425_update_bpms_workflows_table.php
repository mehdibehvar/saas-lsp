<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->string('banner_url', 512)->nullable()->after('name_fa');
        });
    }

    public function down()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->dropColumn('banner_url');
        });
    }
};

