<?php

namespace App\Modules\LMS\Product\Database\Factories;

use App\Core\Platform\Entities\Setting;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductAccessType;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Utilities\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{

    protected $model = Product::class;


    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');
        $ageRange = ['all', 'kids', 'adult'];
        $supportType = ['no-support', 'forum', 'ticketing', 'ticketing-and-forum'];
        $productSuperTypeSetting = Setting::query()->where('key', 'product_product_lms_product_supertype')->first()->options ?? [];

        return [
            'type' => $this->faker->randomElement(ProductType::cases())->value,
            'supertype' => array_rand($productSuperTypeSetting) ?? 'test',
            'age_range' => $ageRange[count($ageRange) - 1],
            'support_type' => $supportType[count($supportType) - 1],
            'slug' => $this->faker->slug,
            'title' => $fakerFa->realText(rand(25, 75)),
            'stream_service' => $this->faker->name,
            'stream_id' => $this->faker->randomNumber(1, 20),
            'starts_at' => $this->faker->dateTime,
            'sale_starts_at' => $this->faker->dateTime,
            'access_type' => $this->faker->randomElement(ProductAccessType::cases())->value,
            'category_id' => $this->faker->numberBetween(1, 50),
            'pre_reqs' => '{}',
            'tags' => '{}',
            'estimated_time' => rand(1000, 9000),
            'price' => $this->faker->numberBetween(100000, 99999999),
            'max_discount_percent' => $this->faker->numberBetween(1, 100),
            'status' => $this->faker->randomElement(ProductStatus::cases())->value,
            'is_on_sale' => rand(0, 1),
            'creator_id' => User::inRandomOrder()->first()->id,
        ];
    }
}
