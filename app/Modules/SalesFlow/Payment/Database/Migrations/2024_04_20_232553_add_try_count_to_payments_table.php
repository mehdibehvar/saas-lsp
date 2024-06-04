<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up()
    {
        Schema::table('salesflow_payments', function (Blueprint $table) {
            $table->unsignedInteger('try_count')->default(0)->after('verified_by');
        });
    }

    public function down()
    {
        Schema::table('salesflow_payments', function (Blueprint $table) {
            $table->dropColumn('try_count');
        });
    }
};
