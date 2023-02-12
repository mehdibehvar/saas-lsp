<?php

namespace App\Core\Access\Database\Factories;

use App\Core\Access\Entities\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoleFactory extends Factory
{
    protected $model = Role::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'name_en' => $this->faker->unique()->name,
            'name_fa' => $fakerFa->name,
        ];
    }
}
