<?php

namespace App\Modules\Gamification\Gift\Database\Seeders;

use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\Gamification\Gift\Enums\GiftAccessMode;
use App\Modules\Gamification\Gift\Enums\GiftType;
use App\Modules\Organization\Entities\Organization;
use Illuminate\Database\Seeder;
use App\Modules\Gamification\Gift\Entities\Gift;

class GiftTableSeeder extends Seeder
{
    public function run()
    {
        Gift::query()
            ->firstOrCreate(['title' => 'PS5'], [
                'organization_id' => Organization::query()->inRandomOrder()->first()->getKey(),
                'creator_id' => SevenGuysSeeder::getRandomUserId(),
                'description' => 'بدو بدو بدو بیا آتیش زدم به مالم',
                'price_value' => 20000000,
                'access_mode' => GiftAccessMode::PUBLIC,
                'gift_type' => GiftType::PHYSICAL,
                'is_active' => rand(0, 1),
            ]);
    }
}
