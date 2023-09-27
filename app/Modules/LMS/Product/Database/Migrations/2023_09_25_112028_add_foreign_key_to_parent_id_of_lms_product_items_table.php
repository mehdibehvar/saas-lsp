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
        Schema::table('lms_product_items', function (Blueprint $table) {
            $table->foreign('parent_id')
                ->on('lms_product_items')
                ->references('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lms_product_items', function (Blueprint $table) {
            $table->dropForeign('lms_product_items_parent_id_foreign');
        });
    }
};
