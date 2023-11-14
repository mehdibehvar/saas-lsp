<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bi_dashboard_widgets', function (Blueprint $table) {
            $table->unsignedInteger('order')->default(1)->after('widget_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bi_dashboard_widgets', function (Blueprint $table) {
            $table->dropColumn('order');
        });
    }
};
