<?php

namespace App\Modules\Marketing\Banner\Database\factories;

use App\Modules\Marketing\Banner\Entities\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;

class BannerFactory extends Factory
{
    protected $model = Banner::class;

    public function definition()
    {
        $faker_fa = \Faker\Factory::create('fa_IR');
        return [
            'slug' => $this->faker->unique()->slug(),
            'title' => $faker_fa->unique()->realText(rand(30, 150)),
            'image' => '',
            'url' => $this->faker->unique()->slug(),
            'width' => rand(100, 500),
            'height' => rand(100, 500),
            'is_active' => rand(0, 1),
            'starts_at' => now(),
            'ends_at' => now()->addDays(rand(1, 10)),
            'meta' => null
        ];
    }
}
