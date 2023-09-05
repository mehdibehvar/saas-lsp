<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('marketing_banner_contents', function (Blueprint $table) {
            $table->foreignId('desktop_image_id')->nullable()->after('promotion_position_id');
            $table->foreignId('mobile_image_id')->nullable()->after('promotion_position_id');
            $table->foreign('desktop_image_id')
                ->on('core_attachments')
                ->references('id')
                ->cascadeOnDelete();
            $table->foreign('mobile_image_id')
                ->on('core_attachments')
                ->references('id')
                ->cascadeOnDelete();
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
            $table->dropForeign(['desktop_image_id']);
            $table->dropForeign(['mobile_image_id']);
            $table->dropColumn(['desktop_image_id', 'mobile_image_id']);
        });
    }
};
