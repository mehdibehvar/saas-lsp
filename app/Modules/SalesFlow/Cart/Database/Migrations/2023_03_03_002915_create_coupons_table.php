<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('creator_id');
            $table->foreign('creator_id')
                ->on('users')
                ->references('id')
                ->onDelete('no action');

            $table->unsignedBigInteger('user_id')->nullable()
                ->comment('For what user?');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->onDelete('set null');

            $table->string('label', 50)->index();
            $table->enum('type', ['amount', 'percent'])->index();

            $table->unsignedInteger('value');
            $table->unsignedInteger('capacity');
            $table->unsignedInteger('available_count');
            $table->unsignedInteger('min_cart_price')->nullable();
            $table->boolean('is_grouped')->default(0)->index();

            $table->json('applicable_entities')->nullable()
                ->comment('[12:"product",35:"product_item"]');
            $table->json('must_have_entities')->nullable()
                ->comment('فعال برای کاربرانی که یکی از این محصولات را داشته باشند');

            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('coupons');
    }
};
