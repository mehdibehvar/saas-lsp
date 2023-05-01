<?php

namespace App\Core\SuperType\Database\Factories;

use App\Core\SuperType\Entities\SuperType;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SuperTypeFactory extends Factory
{
    protected $model = SuperType::class;

    // You should set entity class in create method.
    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'creator_id' => 0,
            'name_en' => $name = ['FAQ', 'Question', 'Feedback', 'Challenge', 'Other'][rand(0, 4)],
            'name_fa' => ['FAQ' => 'پرسش و پاسخ', 'Question' => 'سوال', 'Feedback' => 'بارخورد', 'Challenge' => 'چالش', 'Other' => 'دیگر'][$name],
            'description' => $fakerFa->realText,
        ];
    }
}
