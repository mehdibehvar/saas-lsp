<?php

namespace App\Modules\LMS\Product\Database\Seeders;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::factory()->count(3)->has(ProductItem::factory()->count(3)->create())->create();
    }
}
