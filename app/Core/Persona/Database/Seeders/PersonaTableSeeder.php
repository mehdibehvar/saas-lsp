<?php

namespace App\Core\Persona\Database\Seeders;

use App\Core\Persona\Entities\Persona;
use Illuminate\Database\Seeder;

class PersonaTableSeeder extends Seeder
{
    public function run()
    {
        Persona::factory()
            ->count(5)
            ->create();

        $this->call(PersonaQuizSeeder::class);
    }
}
