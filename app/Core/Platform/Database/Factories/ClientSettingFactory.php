<?php

namespace App\Core\Platform\Database\Factories;

use App\Core\Platform\Entities\ClientSetting;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientSettingFactory extends Factory
{
    protected $model = ClientSetting::class;

    public function definition(): array
    {
        return [
            'key'             => $this->faker->unique()->word() . '_' . $this->faker->unique()->word(),
            'value'           => $this->faker->paragraph(),
            'creator_id'      => User::factory()->create()->id,
            'last_updater_id' => User::factory()->create()->id,
            'created_at'      => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at'      => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}