<?php

namespace App\Modules\HR\Shared\Database\factories;

use App\Core\Access\Entities\Role;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Factories\Factory;

class PositionFactory extends Factory
{
    protected $model = Position::class;

    public function definition(): array
    {
        return [
            'name_fa' => $this->faker->name(),
            'name_en'  => $this->faker->name(),
            'is_hiring' => $this->faker->boolean(),
            'meta' => json_encode([]),
            'roles' => [Role::factory()->create()->id],
        ];
    }
}
