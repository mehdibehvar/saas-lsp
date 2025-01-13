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
        Schema::table('salesflow_carts', function (Blueprint $table) {
            $table->unsignedBigInteger('checked_by')->after('try_pay_count')->nullable();

            $table->foreign('checked_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('salesflow_carts', function (Blueprint $table) {
            $table->dropForeign('salesflow_carts_checked_by_foreign');
            $table->dropColumn(['checked_by']);
        });
    }
};
