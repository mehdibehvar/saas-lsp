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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $mainBrand = DB::table('core_brands')->where('is_main', true)->first();
        if (null == $mainBrand) {
            DB::table('core_brands')->insert([
                'slug'=> setting('brand_name_en'),
                'name_fa'=> setting('brand_name_fa'),
                'name_en'=> setting('brand_name_en'),
                'description'=> 'توضیحات '.setting('brand_name_fa'),
                'order'=> 1,
                'parent_id'=> null,
                'logo'=> setting('logo_url'),
                'is_main'=> true,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $mainBrand = DB::table('core_brands')->where('slug', setting('brand_name_en'))->first();
        $mainBrand?->delete();
    }
};
