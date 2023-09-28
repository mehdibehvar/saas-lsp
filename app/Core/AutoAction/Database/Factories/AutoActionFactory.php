<?php

namespace App\Core\AutoAction\Database\Factories;

use App\Core\Persona\Entities\Persona;
use Illuminate\Database\Eloquent\Factories\Factory;

class AutoActionFactory extends Factory
{
    protected $model = Persona::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'name' => $fakerFa->name,
            'description' => $fakerFa->realText,
            'is_active' => rand(0,1),
        ];
    }
}
