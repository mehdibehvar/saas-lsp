<?php

namespace App\Modules\Gamification\Database\factories;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Entities\Gift;
use App\Modules\Gamification\Enums\GiftAccessMode;
use App\Modules\Gamification\Enums\GiftType;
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
