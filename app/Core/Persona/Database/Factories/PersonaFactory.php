<?php

namespace App\Core\Persona\Database\Factories;

use App\Core\Persona\Entities\Persona;
use Illuminate\Database\Eloquent\Factories\Factory;

class PersonaFactory extends Factory
{
    protected $model = Persona::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'name' => $fakerFa->name,
            'description' => $fakerFa->paragraph,
            'is_active' => rand(0,1),
        ];
    }
}
