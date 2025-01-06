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

namespace App\Core\BPMS\Database\Factories;

use App\Core\BPMS\Entities\FailureReason;
use App\Core\BPMS\Entities\Workflow;
use Illuminate\Database\Eloquent\Factories\Factory;

class FailureReasonFactory extends Factory
{
    protected $model = FailureReason::class;

    public function definition(): array
    {
        return [
            'workflow_id' => Workflow::factory(),
            'reason' => $this->faker->realText(30),
        ];
    }
}
