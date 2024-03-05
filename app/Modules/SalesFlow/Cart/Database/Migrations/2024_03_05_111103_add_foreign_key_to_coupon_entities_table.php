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
        Schema::table('salesflow_coupon_entities', function (Blueprint $table) {
            $table->foreign('coupon_id')->references('id')->on('salesflow_coupons');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('salesflow_coupon_entities', function (Blueprint $table) {
            $table->dropForeign(['coupon_id']);
        });
    }
};
