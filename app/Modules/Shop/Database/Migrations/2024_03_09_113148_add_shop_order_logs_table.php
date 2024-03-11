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

use App\Modules\Shop\Enums\OrderLogType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shop_order_logs', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('creator_id');
            $table->foreignId('order_id');
            $table->tinyInteger('type')->default(OrderLogType::StatusChange->value);
            $table->foreignId('previous_status_id')->nullable();
            $table->foreignId('current_status_id')->nullable();
            $table->text('comment')->nullable();
            $table->boolean('show_to_user')->default(true);

            $table->foreign('creator_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
            $table->foreign('order_id')
                ->on('shop_orders')
                ->references('id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
            ;
            $table->foreign('previous_status_id')
                ->on('core_custom_statuses')
                ->references('id')
                ->nullOnDelete()
            ;
            $table->foreign('current_status_id')
                ->on('core_custom_statuses')
                ->references('id')
                ->nullOnDelete()
            ;
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_order_logs');
    }
};
