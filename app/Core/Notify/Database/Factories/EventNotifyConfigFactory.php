<?php

namespace App\Core\Notify\Database\Factories;

use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventNotifyConfigFactory extends Factory
{
    protected $model = EventNotifyConfig::class;

    public function definition(): array
    {
        return [
            'creator_id' => User::factory(),
            'event_id' => Event::factory(),
            'name' => $this->faker->word(),
            'title' => $this->faker->word(),
            'user_id_column' => 'users.id',
            'is_active' => random_int(0, 1),
        ];
    }

    public function asActive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => 1,
        ]);
    }
}
