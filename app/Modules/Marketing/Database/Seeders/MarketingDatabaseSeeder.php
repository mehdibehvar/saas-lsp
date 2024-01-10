<?php

namespace App\Modules\Marketing\Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use App\Modules\Marketing\Banner\Database\Seeders\BannerSeeder;
use Illuminate\Database\Seeder;
use App\Models\BaseModel;

class MarketingDatabaseSeeder extends Seeder
{
    public function run()
    {
        Model::unguard();

        $this->call(
            BannerSeeder::class,
        );
    }
}
