<?php

namespace App\Core\Notify\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Core\Notify\Entities\NotificationUser;

class NotificationUserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = NotificationUser::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
        ];
    }
}
