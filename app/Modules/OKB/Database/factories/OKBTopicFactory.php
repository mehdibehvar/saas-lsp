<?php

namespace App\Modules\OKB\Database\factories;

use App\Core\EntityCustomType\Entities\EntityCustomType;
use App\Core\Persona\Entities\Persona;
use App\Core\User\Entities\User;
use App\Modules\OKB\Entities\OKBTopic;
use Illuminate\Database\Eloquent\Factories\Factory;

class OKBTopicFactory extends Factory
{
    protected $model = OKBTopic::class;

    // You should set entity class in create method.
    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'creator_id' => User::query()->inRandomOrder()->first()->getKey(),
            'custom_type_id' => EntityCustomType::query()
                ->where('entity', '=', OKBTopic::class)
                ->inRandomOrder()->first()->getKey(),
            'title' => $fakerFa->realText(rand(50, 150)),
            'content' => $fakerFa->realText(rand(500, 1500)),
            'entity_type' => Persona::class,
            'entity_id' => Persona::query()->inRandomOrder()->first()->getKey(),
            'is_public' => rand(0, 1),
        ];
    }
}
