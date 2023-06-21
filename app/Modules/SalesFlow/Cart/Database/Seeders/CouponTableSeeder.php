<?php

namespace App\Modules\SalesFlow\Cart\Database\Seeders;

use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Illuminate\Database\Seeder;

class CouponTableSeeder extends Seeder
{
    public function run()
    {
        Coupon::factory()
            ->count(10)
            ->create();
    }
}
