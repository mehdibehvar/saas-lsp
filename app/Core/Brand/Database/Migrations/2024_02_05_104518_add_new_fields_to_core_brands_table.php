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
        Schema::table('core_brands', function (Blueprint $table) {
            $table->boolean('is_main')->default(false)->after('description');
            $table->unsignedSmallInteger('order')->after('is_main');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('core_brands', function (Blueprint $table) {
            $table->dropColumn([
                'is_main',
                'order',
            ]);
            $table->dropSoftDeletes();
        });
    }
};
