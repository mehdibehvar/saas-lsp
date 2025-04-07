<?php

namespace App\Core\BPMS\Database\Factories;

use App\Core\BPMS\Entities\Source;
use Illuminate\Database\Eloquent\Factories\Factory;

class SourceFactory extends Factory
{
    protected $model = Source::class;

    public function definition()
    {
        return [
            'title' => $this->faker->word(),
            'description' => $this->faker->sentence(),
        ];
    }
}
