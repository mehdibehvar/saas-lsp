<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Enrollment\Database\Factories;

use App\Core\Brand\Entities\Brand;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    public function definition()
    {
        return [
            'hash'        => EnrollmentHashGenerator::generate(),
            'type'        => EnrollmentType::Product->value,
            'user_id'     => random_int(1, 4),
            'entity_type' => (new Product())->getMorphClass(),
            'entity_id'   => Product::factory(),
            'brand_id'    => Brand::factory(),
            'pay_amount'  => random_int(1000000, 3000000),
            'is_active'   => 1,
        ];
    }
}
