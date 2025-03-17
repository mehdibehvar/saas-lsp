<?php

declare(strict_types=1);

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

namespace App\Modules\LMS\Product\Database\Factories;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\CertificationTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

class CertificationTemplateFactory extends Factory
{
    protected $model = CertificationTemplate::class;

    public function definition()
    {
        return [
            'title' => $this->faker->word(),
            'content' => $this->faker->word(),
            'creator_id' => User::factory(),
        ];
    }
}
