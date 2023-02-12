<?php

namespace App\Modules\Gamification\Database\Seeders;

use App\Modules\Gamification\Database\Seeders\BadgeTableSeeder;
use App\Modules\Gamification\Database\Seeders\GiftTableSeeder;
use App\Modules\Gamification\Database\Seeders\UnitTableSeeder;
use Illuminate\Database\Seeder;

class GamificationDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
                        UnitTableSeeder::class,
                        BadgeTableSeeder::class,
                        GiftTableSeeder::class,
                    ]);
    }
}
