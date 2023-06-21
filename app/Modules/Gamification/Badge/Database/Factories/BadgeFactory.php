<?php

namespace App\Modules\Gamification\Badge\Database\Factories;

use App\Modules\Gamification\Badge\Entities\Badge;
use Illuminate\Database\Eloquent\Factories\Factory;

class BadgeFactory extends Factory
{
    protected $model = Badge::class;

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
