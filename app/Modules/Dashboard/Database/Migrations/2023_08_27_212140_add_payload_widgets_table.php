<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('dashboard_widgets', function (Blueprint $table) {
            $table->json('payload')->nullable()->after('is_active');
        });
    }

    public function down()
    {
        Schema::table('dashboard_widgets', function (Blueprint $table) {
            $table->dropColumn('payload');
        });
    }
};
