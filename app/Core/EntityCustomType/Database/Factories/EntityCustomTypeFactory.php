<?php

namespace App\Core\EntityCustomType\Database\Factories;

use App\Core\EntityCustomType\Entities\EntityCustomType;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EntityCustomTypeFactory extends Factory
{
    protected $model = EntityCustomType::class;

    // You should set entity class in create method.
    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'creator_id' => User::query()->inRandomOrder()->first()->getKey(),
            'name_en' => $name = ['FAQ', 'Question', 'Feedback', 'Challenge', 'Other'][rand(0,4)],
            'name_fa' => ['FAQ' => 'پرسش و پاسخ', 'Question' => 'سوال', 'Feedback' => 'بارخورد', 'Challenge' => 'چالش', 'Other' => 'دیگر'][$name],
            'description' => $fakerFa->realText,
        ];
    }
}
