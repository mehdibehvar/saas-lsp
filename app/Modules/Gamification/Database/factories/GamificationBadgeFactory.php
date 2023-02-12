<?php

namespace App\Modules\Gamification\Database\factories;

use App\Modules\Gamification\Entities\GamificationBadge;
use Illuminate\Database\Eloquent\Factories\Factory;

class GamificationBadgeFactory extends Factory
{
    protected $model = GamificationBadge::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'name_en' => $this->faker->unique()->name,
            'name_fa' => $fakerFa->name,
            'icon_image' => 'test',
            'icon_code' => 'None',
            'is_active' => rand(0,1),
            'badge_group' => $fakerFa->title,
            'order_in_group' => rand(1,3),
        ];
    }
}
