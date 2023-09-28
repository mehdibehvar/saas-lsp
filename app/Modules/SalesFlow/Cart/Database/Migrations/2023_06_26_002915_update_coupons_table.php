<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        Schema::table('salesflow_coupons', function (Blueprint $table) {
            $table->boolean('apply_separately_to_all')->default(0)->after('is_grouped');
        });
    }

    public function down()
    {
        Schema::table('salesflow_coupons', function (Blueprint $table) {
            $table->dropColumn('apply_separately_to_all');
        });
    }
};
