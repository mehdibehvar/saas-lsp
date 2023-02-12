<?php

namespace App\Modules\Gamification\Database\factories;

use App\Modules\Gamification\Entities\GamificationUnit;
use App\Modules\Gamification\Enums\UnitType;
use Illuminate\Database\Eloquent\Factories\Factory;

class GamificationUnitFactory extends Factory
{
    protected $model = GamificationUnit::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'type' => UnitType::cases()[rand(0, count(UnitType::cases()) -1)],
            'name_en' => $this->faker->unique()->name,
            'name_fa' => $fakerFa->name,
            'icon_image' => 'test',
            'icon_code' => 'None',
            'is_buyable' => $isBuyable = rand(0,1),
            'is_cashable' => $isBuyable,
            'is_active' => rand(0,1),
            'price' => rand(1000, 5000),
        ];
    }
}
