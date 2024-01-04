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
        Schema::table('cms_hooks', function (Blueprint $table) {
            $table->string('landing_short_url')->nullable()->after('status');
            $table->string('download_short_url')->nullable()->after('landing_short_url');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cms_hooks', function (Blueprint $table) {
            $table->dropColumn([
                'landing_short_url',
                'download_short_url',
            ]);
        });
    }
};
