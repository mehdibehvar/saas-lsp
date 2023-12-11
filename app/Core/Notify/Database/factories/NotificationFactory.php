<?php

namespace App\Core\Notify\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Core\Notify\Entities\Notification;

class NotificationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Notification::class;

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
