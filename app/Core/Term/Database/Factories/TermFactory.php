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
        $fakerFa = \Faker\Factory::create('fa_IR');
        $nameEn  = $this->faker->unique()->name;
        $nameFa  = $fakerFa->name;

        return [
            'type'             => $this->faker->randomElement(TermType::cases())->value,
            'slug'             => Str::slug($nameEn),
            'name_en'          => $nameEn,
            'name_fa'          => $nameFa,
            'related_keywords' => null,
            'content'          => $fakerFa->realText(random_int(50, 200)),
            'is_featured'      => false,
            'parent_id'        => null,
            'module'           => $this->faker->randomElement(TermModule::cases())->value,
            'related'          => null,
        ];
    }

    public function asCategory(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TermType::Category,
        ]);
    }
}
