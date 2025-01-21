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
        Schema::table('lms_products', function (Blueprint $table) {
            $table->unsignedTinyInteger('landing_type')->default(3)
                ->after('custom_landing')
                ->comment('1:micro, 2:small, 3:full, 4:event');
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
            $table->dropColumn('landing_type');
        });
    }
};
