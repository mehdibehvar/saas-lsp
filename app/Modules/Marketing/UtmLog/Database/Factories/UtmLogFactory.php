<?php

namespace App\Modules\Marketing\UtmLog\Database\Factories;

use App\Modules\Marketing\UtmLog\Entities\UtmLog;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

class UtmLogFactory extends Factory
{
    protected $model = UtmLog::class;

    public function definition()
    {
        $entityType = Arr::random([
            'users',
            'salesflow_carts',
            'lms_enrollments',
            'salesflow_payments',
            'core_comments',
        ]);

        return [
            'entity_type' => $entityType,
            'entity_id' => 0,
            'user_id' => 0,
            'medium' => $this->faker->realText(rand(15, 30)),
            'device' => $this->faker->realText(rand(15, 30)),
            'source' => $this->faker->realText(rand(15, 30)),
            'campaign' => $this->faker->realText(rand(15, 30)),
            'ip' => $this->faker->ipv4(),
        ];
    }
}
