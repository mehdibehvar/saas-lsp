<?php

namespace App\Modules\OKB\Database\factories;

use App\Core\EntityCustomType\Entities\EntityCustomType;
use App\Core\Persona\Entities\Persona;
use App\Core\User\Entities\User;
use App\Modules\OKB\Entities\OKBReply;
use App\Modules\OKB\Entities\OKBTopic;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;

class OKBReplyFactory extends Factory
{
    protected $model = OKBReply::class;

    // You should set entity class in create method.
    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'replier_id' => User::query()->inRandomOrder()->first()->getKey(),
            'okb_topic_id' => Topic::query()->inRandomOrder()->first()->getKey(),
            'content' => $fakerFa->realText(rand(500, 1500)),
        ];
    }
}
