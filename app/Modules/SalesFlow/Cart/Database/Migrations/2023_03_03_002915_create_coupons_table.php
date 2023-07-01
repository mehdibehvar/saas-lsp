<?php

use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        Schema::create('salesflow_coupons', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('creator_id');
            $table->foreign('creator_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->string('label', 50)->unique();
            $table->enum('type', array_column(CouponType::cases(), 'value'))->index();

            $table->unsignedInteger('value');
            $table->unsignedInteger('capacity');
            $table->unsignedInteger('available_count');
            $table->unsignedInteger('min_cart_price')->nullable();
            $table->boolean('is_grouped')->default(0)->index();

            $table->json('applicable_entities')->nullable()
                ->comment('["table_name":[1,2,3],"table_name2":[4,56]]');
            $table->json('applicable_users')->nullable()
                ->comment('For what user');
            $table->json('must_have_entities')->nullable()
                ->comment('فعال برای کاربرانی که یکی از این محصولات را داشته باشند');

            $table->timestamp('expires_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('salesflow_coupons');
    }
};
