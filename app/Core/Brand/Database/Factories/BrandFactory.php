<?php

namespace App\Core\Brand\Database\Factories;

use App\Core\Brand\Entities\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;

class BrandFactory extends Factory
{
    protected $model = Brand::class;

    public function definition()
    {
        return [
            'slug' => $this->faker->slug(),
            'name_en' => $this->faker->word(),
            'name_fa' => $this->faker->word(),
            'unique_code' => $this->faker->unique()->word(),
            'order' => rand(1, 100)
        ];
    }
}
