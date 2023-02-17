<?php

namespace App\Modules\Gamification\Gift\Database\Factories;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Gift\Entities\Gift;
use App\Modules\Gamification\Gift\Enums\GiftAccessMode;
use App\Modules\Gamification\Gift\Enums\GiftType;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Modules\Organization\Entities\Organization;

class GiftFactory extends Factory
{
    protected $model = Gift::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'organization_id' => Organization::query()->inRandomOrder()->first()->getKey(),
            'creator_id' => User::query()->inRandomOrder()->first()->getKey(),
            'title' => $fakerFa->title,
            'description' => $fakerFa->paragraph,
            'price_value' => rand(1000, 5000),
            'access_mode' => GiftAccessMode::cases()[rand(0, count(GiftAccessMode::cases()) -1)],
            'gift_type' => GiftType::cases()[rand(0, count(GiftType::cases()) -1)],
            'is_active' => rand(1,0),
        ];
    }
}
