<?php

use App\Modules\Shop\Enums\OrderShipmentMethod;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use \App\Core\Location\Database\Seeders\CountrySeeder;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shop_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->index();
            $table->foreignId('cart_id')->index();
            $table->foreignId('payment_id')->index();
            $table->string('code')->nullable();
            $table->decimal('pay_amount', 10)->default(0);
            $table->enum('shipment_method', array_column(OrderShipmentMethod::cases(), 'value'))
                ->default(OrderShipmentMethod::Pishtaz->value);
            $table->json('address')->nullable();
            $table->foreignId('current_status_id')->nullable();
            $table->json('status_logs')->nullable();
            $table->string('shipment_tracking_code', 64)->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete();

            $table->foreign('cart_id')
                ->on('salesflow_carts')
                ->references('id')
                ->cascadeOnDelete();

            $table->foreign('payment_id')
                ->on('salesflow_payments')
                ->references('id')
                ->cascadeOnDelete();

            $table->foreign('current_status_id')
                ->on('core_custom_statuses')
                ->references('id')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shop_orders');
    }
};
