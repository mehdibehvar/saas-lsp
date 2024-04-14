<?php

declare(strict_types=1);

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

use App\Core\Brand\Entities\Brand;
use App\Core\Brand\Enums\BrandSupervisorType;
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
            $table->foreignId('parent_id')->nullable()->change();
            $table->foreign('parent_id')
                ->on('core_brands')
                ->references('id')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('core_brands', static function (Blueprint $table): void {
            $table->dropForeign(['parent_id']);
        });

        Schema::table('core_brands', static function (Blueprint $table): void {
            $table->integer('parent_id')->nullable()->change();
        });
    }
};
