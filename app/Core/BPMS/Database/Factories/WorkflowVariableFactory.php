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

use App\Core\BPMS\Entities\WorkflowVariable;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkflowVariableFactory extends Factory
{
    protected $model = WorkflowVariable::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'type'                   => $this->faker->randomElement(WorkflowVariablesType::cases())->value,
            'name_en'                => $this->faker->realText(random_int(25, 45)),
            'name_fa'                => $fakerFa->realText(random_int(25, 45)),
            'description'            => $fakerFa->realText(random_int(250, 350)),
            'is_key'                 => random_int(0, 1),
            'display_in_client_form' => $isKey = random_int(0, 1),
            'validation'             => $isKey ? 'required' : 'nullable',
        ];
    }
}
