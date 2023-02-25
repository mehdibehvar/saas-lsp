<?php

namespace App\Modules\Support\Database\Factories;

use App\Core\Persona\Entities\Persona;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReplyFactory extends Factory
{
    protected $model = Reply::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'replier_id' => User::query()->inRandomOrder()->first()->getKey(),
            'topic_id' => Topic::query()->inRandomOrder()->first()->getKey(),
            'content' => $fakerFa->realText(rand(500, 1500)),
        ];
    }
}
