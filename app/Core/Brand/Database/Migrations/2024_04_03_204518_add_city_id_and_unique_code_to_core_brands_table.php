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
        Schema::table('core_brands', static function (Blueprint $table): void {
            $table->foreignId('city_id')->nullable()->after('parent_id');
            $table->string('unique_code')->nullable()->after('name_en');
            $table->foreign('city_id')
                ->on('location_cities')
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
        Schema::table('core_brands', static function (Blueprint $table): void {
            $table->dropForeign(['city_id']);
            $table->dropColumn([
                'city_id',
                'unique_code',
            ]);
        });
    }
};
