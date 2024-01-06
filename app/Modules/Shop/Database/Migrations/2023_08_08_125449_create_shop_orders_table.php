<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Modules\Shop\Enums\OrderShipmentMethod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shop_orders', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->index();
            $table->foreignId('cart_id')->index();
            $table->foreignId('payment_id')->index();
            $table->string('code')->nullable();
            $table->decimal('pay_amount', 10)->default(0);
            $table->enum('shipment_method', array_column(OrderShipmentMethod::cases(), 'value'))
                ->default(OrderShipmentMethod::Pishtaz->value)
            ;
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
                ->cascadeOnDelete()
            ;

            $table->foreign('cart_id')
                ->on('salesflow_carts')
                ->references('id')
                ->cascadeOnDelete()
            ;

            $table->foreign('payment_id')
                ->on('salesflow_payments')
                ->references('id')
                ->cascadeOnDelete()
            ;

            $table->foreign('current_status_id')
                ->on('core_custom_statuses')
                ->references('id')
                ->nullOnDelete()
            ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_orders');
    }
};
