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
        Schema::table('lms_reviews', function (Blueprint $table) {
            if (Schema::hasColumns('lms_reviews', ['type', 'product_id', 'item_id', 'criticism', 'audio_url', 'video_url'])) {
                $table->dropColumn('type');
                $table->dropColumn('product_id');
                $table->dropColumn('item_id');
                $table->dropColumn('criticism');
                $table->dropColumn('audio_url');
                $table->dropColumn('video_url');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
