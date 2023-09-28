<?php

namespace App\Modules\Gamification\Shared\Database\Seeders;

use App\Modules\Gamification\Badge\Database\Seeders\BadgeTableSeeder;
use App\Modules\Gamification\Gift\Database\Seeders\GiftTableSeeder;
use App\Modules\Gamification\Unit\Database\Seeders\UnitTableSeeder;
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
