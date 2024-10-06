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
            $table->dropForeign(['desktop_image_id']);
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
            $table->foreign('desktop_image_id')
                ->references('id')
                ->on('core_attachments')
                ->cascadeOnDelete();
        });
    }
};
