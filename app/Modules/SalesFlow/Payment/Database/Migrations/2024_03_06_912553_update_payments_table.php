<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('salesflow_payments', function (Blueprint $table) {
            $table->json('gateway_responses')->nullable()->after('error_messages');
        });
    }

    public function down()
    {
        Schema::table('salesflow_payments', function (Blueprint $table) {
            $table->dropColumn('gateway_responses');
        });
    }
};
