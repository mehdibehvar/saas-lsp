<?php

namespace App\Modules\Support\Database\Factories;

use App\Core\Persona\Entities\Persona;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;

class TopicFactory extends Factory
{
    protected $model = Topic::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'creator_id' => User::query()->inRandomOrder()->first()->getKey(),
            'section' => rand(1,3),
            'title' => $fakerFa->title,
            'content' => $fakerFa->realText,
            'entity_type' => Persona::class,
            'entity_id' => Persona::query()->inRandomOrder()->first()->getKey(),
            'status' => rand(1,5),
            'is_anonymous' => rand(0,1),
        ];
    }
}
