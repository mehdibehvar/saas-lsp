<?php

namespace App\Modules\SalesFlow\Cart\Database\Seeders;

use Illuminate\Database\Seeder;

ini_set('memory_limit', '-1');

class CartDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
                        CouponTableSeeder::class,
                    ]);
    }
}
