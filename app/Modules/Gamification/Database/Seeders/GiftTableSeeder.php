<?php

namespace App\Modules\Gamification\Database\Seeders;

use App\Modules\Gamification\Enums\GiftAccessMode;
use App\Modules\Gamification\Enums\GiftType;
use Illuminate\Database\Seeder;
use App\Modules\Gamification\Entities\GamificationGift;

class GiftTableSeeder extends Seeder
{
    public function run()
    {
        GamificationGift::factory()
            ->create([
                         'organization_id' => 1,
                         'creator_id' => 1,
                         'title' => 'PS5',
                         'description' => 'بدو بدو بدو بیا آتیش زدم به مالم',
                         'price_value' => 20000000,
                         'access_mode' => GiftAccessMode::PUBLIC,
                         'gift_type' => GiftType::PHYSICAL,
                         'is_active' => rand(1,0),
                     ]);
    }
}
