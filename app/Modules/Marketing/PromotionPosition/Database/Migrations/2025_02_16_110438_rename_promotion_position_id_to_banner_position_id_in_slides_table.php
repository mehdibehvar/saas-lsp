<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('marketing_banner_position_slides', function (Blueprint $table) {
            $table->dropForeign('marketing_banner_contents_promotion_position_id_foreign');

            $table->renameColumn('promotion_position_id', 'banner_position_id');

            $table->foreign('banner_position_id')
                ->references('id')
                ->on('marketing_banner_positions')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('marketing_banner_position_slides', function (Blueprint $table) {
            $table->dropForeign(['banner_position_id']);

            $table->renameColumn('banner_position_id', 'promotion_position_id');
        });
    }
};
