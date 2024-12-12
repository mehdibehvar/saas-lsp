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

namespace App\Core\Term\Database\Factories;

use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TermFactory extends Factory
{
    protected $model = Term::class;

    public function definition()
    {
        $faker_fa = \Faker\Factory::create('fa_IR');
        $name_en  = $this->faker->unique()->name;
        $name_fa  = $faker_fa->name;

        return [
            'type'             => $this->faker->randomElement(TermType::cases())->value,
            'slug'             => Str::slug($name_en),
            'name_en'          => $name_en,
            'name_fa'          => $name_fa,
            'related_keywords' => null,
            'content'          => $faker_fa->realText(random_int(50, 200)),
            'is_featured'      => false,
            'parent_id'        => null,
            'module'           => $this->faker->randomElement(TermModule::cases())->value,
            'related'          => null,
        ];
    }

    public function category(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TermType::Category,
        ]);
    }
}
