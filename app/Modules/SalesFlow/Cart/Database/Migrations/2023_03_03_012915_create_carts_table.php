<?php

use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('coupon_id')->nullable();
            $table->foreign('coupon_id')
                ->on('coupons')
                ->references('id')
                ->onDelete('set null');

            $table->unsignedInteger('total_price')->nullable();
            $table->unsignedInteger('final_price')->nullable()
                ->comment('after discounts');
            $table->unsignedInteger('items_count')->default(0);

            $table->enum('status', array_column(CartStatus::cases(), 'value'))->index();
            $table->string('ip', 64);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('carts');
    }
};
