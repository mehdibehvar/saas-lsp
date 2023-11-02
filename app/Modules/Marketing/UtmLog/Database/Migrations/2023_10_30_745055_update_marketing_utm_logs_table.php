<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        Schema::table('marketing_utm_logs', function (Blueprint $table) {
            $table->json('user_agent_info')->nullable()
                ->after('device');
        });
    }

    public function down()
    {
        Schema::table('marketing_utm_logs', function (Blueprint $table) {
            $table->dropColumn('user_agent_info');
        });
    }
};
