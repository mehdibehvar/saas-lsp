<?php

namespace App\Modules\Gamification\Gift\Database\Factories;

use App\Modules\Gamification\Gift\Entities\Gift;
use App\Modules\Gamification\Gift\Enums\GiftAccessMode;
use App\Modules\Gamification\Gift\Enums\GiftType;
use Illuminate\Database\Eloquent\Factories\Factory;

class GiftFactory extends Factory
{
    protected $model = Gift::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'organization_id' => 0,
            'creator_id' => 0,
            'title' => $fakerFa->title,
            'description' => $fakerFa->paragraph,
            'price_value' => rand(1000, 5000),
            'access_mode' => $this->faker->randomElement(GiftAccessMode::cases())->value,
            'gift_type' => $this->faker->randomElement(GiftType::cases())->value,
            'is_active' => rand(1,0),
        ];
    }
}
