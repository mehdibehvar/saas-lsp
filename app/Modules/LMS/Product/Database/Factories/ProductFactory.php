<?php

namespace App\Modules\LMS\Product\Database\Factories;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Enums\ProductAccessType;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductType;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{

    protected $model = \App\Modules\LMS\Product\Entities\Product::class;


    public function definition()
    {
        $tsf = ['t', 's', 'f'];
        $ageRange = ['all', 'kids', 'adult'];
        $supportType = ['no-support', 'forum', 'ticketing', 'ticketing-and-forum'];

        return [
            'type' => ProductType::cases()[rand(0, count(ProductType::cases()) - 1)],
            'tsf' => $tsf[count($tsf) - 1],
            'age_range' => $ageRange[count($ageRange) - 1],
            'support_type' => $supportType[count($supportType) - 1],
            'slug' => $this->faker->slug,
            'title' => $this->faker->title,
            'stream_service' => $this->faker->name,
            'stream_id' => $this->faker->randomNumber(1, 20),
            'starts_at' => $this->faker->dateTime,
            'sale_starts_at' => $this->faker->dateTime,
            'access_type' => ProductAccessType::cases()[rand(0, count(ProductAccessType::cases()) - 1)],
            'category_id' => $this->faker->numberBetween(1, 50),
            'pre_reqs' => '{}',
            'tags' => '{}',
            'estimated_time' => rand(1000, 9000),
            'price' => $this->faker->numberBetween(100000, 99999999),
            'max_discount_percent' => $this->faker->numberBetween(1, 100),
            'status' => ProductStatus::cases()[rand(0, count(ProductStatus::cases()) - 1)],
            'is_on_sale' => rand(0, 1),
            'creator_id' => User::inRandomOrder()->first()->id,
        ];
    }
}
