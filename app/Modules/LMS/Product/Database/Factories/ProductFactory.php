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
        $productSuperTypeSetting = json_decode(Setting::where('key', 'product_product_lms_product_supertype')->first()->options ?? '', true) ?? [];

        return [
            'type' => ProductType::cases()[rand(0, count(ProductType::cases()) - 1)],
            'lms_product_supertype' => $productSuperTypeSetting[rand(0, count($productSuperTypeSetting) - 1)] ?? 'test',
            'age_range' => $ageRange[count($ageRange) - 1],
            'support_type' => $supportType[count($supportType) - 1],
            'slug' => $this->faker->slug,
            'title' => $fakerFa->realText(rand(25, 75)),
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
