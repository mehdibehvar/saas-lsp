<?php

namespace App\Modules\Marketing\Database\Seeders;

use App\Modules\Marketing\Banner\Database\Seeders\BannerSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class MarketingDatabaseSeeder extends Seeder
{
    public function run()
    {
        Model::unguard();

        $this->call(
            BannerSeeder::class,
        );
        // $this->call("OthersTableSeeder");
    }
}
