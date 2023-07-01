<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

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
            $table->dropColumn([
                'banner_url',
                'catalogue_url',
            ]);
            $table->json('meta')->nullable()->after('cycle_days');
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
            $table->dropColumn('meta');
            $table->string('banner_url')->nullable()->after('status');
            $table->string('catalogue_url')->nullable()->after('banner_url');
        });
    }
};
