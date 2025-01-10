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
            $table->timestamp('checked_at')->after('try_pay_count')->nullable();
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
            $table->dropColumn(['checked_at']);
        });
    }
};
