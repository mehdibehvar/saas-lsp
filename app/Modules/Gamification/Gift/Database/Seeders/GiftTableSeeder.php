<?php

namespace App\Modules\Gamification\Gift\Database\Seeders;

use App\Modules\Gamification\Gift\Enums\GiftAccessMode;
use App\Modules\Gamification\Gift\Enums\GiftType;
use Illuminate\Database\Seeder;
use App\Modules\Gamification\Gift\Entities\Gift;

class GiftTableSeeder extends Seeder
{
    public function run()
    {
        Gift::factory()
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
