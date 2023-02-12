<?php

namespace App\Modules\Gamification\Database\Seeders;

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
