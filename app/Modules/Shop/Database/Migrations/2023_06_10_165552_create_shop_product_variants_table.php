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

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shop_product_variants', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id');
            $table->foreignId('attribute_id');
            $table->foreignId('attribute_value_id');
            $table->decimal('price', 10)->default(0);
            $table->decimal('price_percent', 10)->default(0);
            $table->bigInteger('inventory')->default(1);
            $table->bigInteger('min_buy')->default(1);
            $table->bigInteger('max_buy')->default(1);
            $table->timestamps();
            $table->foreign('product_id')
                ->on('shop_products')
                ->references('id')
                ->cascadeOnDelete()
            ;
            $table->foreign('attribute_id')
                ->on('core_attributes')
                ->references('id')
                ->cascadeOnDelete()
            ;
            $table->foreign('attribute_value_id')
                ->on('core_attribute_values')
                ->references('id')
                ->cascadeOnDelete()
            ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_product_variants');
    }
};
