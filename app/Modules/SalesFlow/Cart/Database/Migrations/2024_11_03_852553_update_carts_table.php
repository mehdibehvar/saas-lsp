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

return new class extends Migration {
    public function up(): void
    {
        Schema::table('salesflow_carts', static function (Blueprint $table): void {
            $table->unsignedBigInteger('creator_id')
                ->nullable()
                ->after('id')
            ;
            $table->foreign('creator_id', 'salesflow_carts_creator_foreign')
                ->on('users')
                ->references('id')
                ->nullOnDelete()
            ;
            $table->tinyInteger('type')
                ->index('cart_type_index')
                ->default(1)
                ->after('status')
                ->comment('1: cart, 2: proforma, 3: invoice')
            ;
            $table->boolean('is_installment')
                ->default(false)
                ->after('type')
            ;
            $table->dateTime('expires_at')
                ->nullable()
                ->after('try_pay_count')
            ;
        });
    }

    public function down(): void
    {
        Schema::table('salesflow_carts', static function (Blueprint $table): void {
            $table->dropColumn(['expires_at', 'is_installment']);
            $table->dropIndex('cart_type_index');
            $table->dropColumn('type');
            $table->dropForeign('salesflow_carts_creator_foreign');
            $table->dropColumn('creator_id');
        });
    }
};
