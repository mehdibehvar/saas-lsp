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
        $mainBrand = Brand::where('is_main', true)->first();
        if (null == $mainBrand) {
            Brand::create([
                'slug'=> 'main-brand',
                'name_fa'=> 'نام برند اصلی',
                'name_en'=> 'main brand name',
                'description'=> 'توضیحات برند اصلی',
                'order'=> 1,
                'parent_id'=> null,
                'logo'=> null,
                'is_main'=> true,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $mainBrand = Brand::where('slug', 'main-brand')->first();
        if (null !== $mainBrand) {
            $mainBrand->delete();
        }
    }
};
