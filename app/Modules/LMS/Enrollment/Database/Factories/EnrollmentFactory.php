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
            'type' => EnrollmentType::Product->value,
            'user_id' => rand(1, 4),
            'entity_type' => 'lms_products',
            'entity_id' => rand(1, 2),
            'pay_amount' => rand(1000000, 3000000),
            'is_active' => 1,
        ];
    }
}
