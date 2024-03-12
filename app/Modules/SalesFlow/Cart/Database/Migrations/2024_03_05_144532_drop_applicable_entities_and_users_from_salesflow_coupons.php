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
        Schema::table('salesflow_coupons', static function (Blueprint $table): void {
            $table->dropColumn([
                'applicable_entities',
                'applicable_users',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salesflow_coupons', static function (Blueprint $table): void {
            $table->json('applicable_entities')->nullable()
                ->comment('["table_name":[1,2,3],"table_name2":[4,56]]')
                ->after('apply_separately_to_all')
            ;
            $table->json('applicable_users')->nullable()
                ->comment('For what user')
                ->after('applicable_entities')
            ;
        });
    }
};
