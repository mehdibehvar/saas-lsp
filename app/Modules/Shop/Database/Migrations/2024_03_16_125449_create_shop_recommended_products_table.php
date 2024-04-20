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
        Schema::create('shop_recommended_products', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id');
            $table->foreignId('recommend_product_id');
            $table->foreign('product_id')
                ->on('shop_products')
                ->references('id')
                ->cascadeOnDelete()
            ;
            $table->foreign('recommend_product_id')
                ->on('shop_products')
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
        Schema::dropIfExists('shop_recommended_products');
    }
};
