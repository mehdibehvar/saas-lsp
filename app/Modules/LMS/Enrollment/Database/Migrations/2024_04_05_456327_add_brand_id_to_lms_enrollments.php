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
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class() extends Migration {


    public function up(): void
    {
        Schema::table('lms_enrollments', function (Blueprint $table) {
            $table->foreignId('brand_id')->nullable()->after('user_id');
            $table->foreign('brand_id')
                ->on('core_brands')
                ->references('id')
                ->cascadeOnDelete();
        });
        $brand = Brand::where('is_main', true)->first();
        if ($brand !== null) {
            Enrollment::query()->chunkById(100, function ($enrollments) use ($brand) {
                Enrollment::query()->whereIn('id', $enrollments->pluck('id')->toArray())->update([
                    'brand_id' => $brand->id,
                ]);
            });
        }
    }

    public function down(): void
    {

        Schema::table('lms_enrollments', function (Blueprint $table) {
            $table->dropForeign(['brand_id']);
            $table->dropColumn('brand_id');
        });
    }

};
