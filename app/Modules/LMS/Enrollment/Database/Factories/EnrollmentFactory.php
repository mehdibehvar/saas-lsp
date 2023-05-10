<?php

namespace App\Modules\LMS\Enrollment\Database\Factories;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{

    protected $model = Enrollment::class;

    public function definition()
    {
        return [
            'hash' => EnrollmentHashGenerator::generate(),
            'type' => $this->faker->randomElement(EnrollmentType::cases()),
            'user_id' => rand(1, 4),
            'entity_type' => $this->faker->randomElement([Product::class, ProductItem::class]),
            'entity_id' => rand(1, 2),
            'pay_amount' => rand(1000000, 3000000),
            'is_active' => 1,
        ];
    }
}
