<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lms_products', function (Blueprint $table) {
            DB::table('lms_products')
                ->where('use_streaming', 0)
                ->whereNotNull('stream_id')
                ->whereNotNull('stream_service')
                ->update([
                    'use_streaming' => 1,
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
        Schema::table('lms_products', function (Blueprint $table) {
            //
        });
    }
};
