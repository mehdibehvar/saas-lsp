<?php

namespace App\Modules\Marketing\Banner\Database\Seeders;

use App\Modules\Marketing\Banner\Entities\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run()
    {
        Banner::factory()->count(rand(5, 10))->create();
    }
}
