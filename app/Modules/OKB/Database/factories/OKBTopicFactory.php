<?php

namespace App\Modules\OKB\Database\factories;

use App\Core\EntityCustomType\Entities\EntityCustomType;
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
            'creator_id' => 1,
            'custom_type_id' => 1,
            'title' => $fakerFa->realText(rand(50, 150)),
            'content' => $fakerFa->realText(rand(500, 1500)),
            'is_public' => rand(0, 1),
        ];
    }
}
