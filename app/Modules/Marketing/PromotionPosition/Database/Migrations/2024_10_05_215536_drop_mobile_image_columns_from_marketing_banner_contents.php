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
            $table->dropColumn(['mobile_image_id', 'mobile_image_url']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('marketing_banner_contents', function (Blueprint $table) {
            $table->unsignedBigInteger('mobile_image_id')->nullable()->after('promotion_position_id');
            $table->string('mobile_image_url')->nullable()->after('mobile_image_id');
        });
    }
};
