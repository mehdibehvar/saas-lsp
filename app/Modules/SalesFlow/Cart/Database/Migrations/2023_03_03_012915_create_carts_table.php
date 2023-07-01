<?php

use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up()
    {
        Schema::create('salesflow_carts', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('coupon_id')->nullable();
            $table->foreign('coupon_id')
                ->on('salesflow_coupons')
                ->references('id')
                ->nullOnDelete();

            $table->unsignedInteger('total_price')->nullable();
            $table->unsignedInteger('final_price')->nullable()
                ->comment('after discounts');
            $table->unsignedInteger('items_count')->default(0);

            $table->enum('status', array_column(CartStatus::cases(), 'value'))->index();
            $table->string('ip', 32);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('salesflow_carts');
    }
};
