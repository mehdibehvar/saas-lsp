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
    public function up(): void
    {
        Schema::table('marketing_banner_contents', function (Blueprint $table) {
            $table->dropColumn(['desktop_image_id','desktop_image_url']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('marketing_banner_contents', function (Blueprint $table) {
            $table->unsignedBigInteger('desktop_image_id')->nullable()->after('mobile_image_url');
            $table->string('desktop_image_url', 1024)->nullable();
        });
    }
};
