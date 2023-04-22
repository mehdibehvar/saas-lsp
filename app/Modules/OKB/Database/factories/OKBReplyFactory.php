<?php

namespace App\Modules\OKB\Database\factories;

use App\Modules\OKB\Entities\OKBReply;
use Illuminate\Database\Eloquent\Factories\Factory;

class OKBReplyFactory extends Factory
{
    protected $model = OKBReply::class;

    // You should set entity class in create method.
    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'replier_id' => 0,
            'okb_topic_id' => 0,
            'content' => $fakerFa->realText(rand(500, 1500)),
        ];
    }
}
