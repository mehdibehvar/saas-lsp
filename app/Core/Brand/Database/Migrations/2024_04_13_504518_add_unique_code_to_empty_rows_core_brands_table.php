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
use App\Core\Brand\Utility\BrandUtility;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('core_brands')->chunkById(50, function ($rows) {
            foreach ($rows as $row) {
                DB::table('core_brands')
                    ->where('id', $row->id)
                    ->update(['unique_code' => BrandUtility::generateRandomCode()]);
            }
        });
        Schema::table('core_brands', static function (Blueprint $table): void {
            $table->string('unique_code')->nullable(false)->change();
            $table->unique('unique_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('core_brands', static function (Blueprint $table): void {
            $table->dropUnique(['unique_code']);
            $table->string('unique_code')->nullable()->change();
        });
    }
};
