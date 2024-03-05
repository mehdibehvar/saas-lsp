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
        Schema::table('salesflow_coupons', function (Blueprint $table) {
            $table->dropColumn([
                'applicable_entities',
                'applicable_users',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('salesflow_coupons', function (Blueprint $table) {

            $table->json('applicable_entities')->nullable()
                ->comment('["table_name":[1,2,3],"table_name2":[4,56]]')
                ->after('apply_separately_to_all');
            $table->json('applicable_users')->nullable()
                ->comment('For what user')
                ->after('applicable_entities');
        });
    }
};
