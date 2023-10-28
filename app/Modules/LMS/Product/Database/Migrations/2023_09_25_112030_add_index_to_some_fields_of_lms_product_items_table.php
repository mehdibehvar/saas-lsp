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
            $table->index('type');
            $table->index('order');
            $table->index('deleted_at');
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
            $table->dropIndex('lms_product_items_type_index');
            $table->dropIndex('lms_product_items_order_index');
            $table->dropIndex('lms_product_items_deleted_at_index');
        });
    }
};
