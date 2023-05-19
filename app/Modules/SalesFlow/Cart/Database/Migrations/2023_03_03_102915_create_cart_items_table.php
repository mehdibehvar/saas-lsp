<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        Schema::create('salesflow_cart_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('cart_id');
            $table->foreign('cart_id')
                ->on('salesflow_carts')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('coupon_id')->nullable();
            $table->foreign('coupon_id')
                ->on('salesflow_coupons')
                ->references('id')
                ->cascadeOnDelete();

            $table->string('entity_type', 191)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->index([
                              'entity_type',
                              'entity_id',
                          ], 'topic_entity_type_entity_id_index');

            $table->unsignedInteger('price');
            $table->unsignedInteger('final_price')
                ->comment('after discounts');
            $table->unsignedInteger('quantity');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('salesflow_cart_items');
    }
};
