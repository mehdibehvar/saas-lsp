<?php

namespace App\Core\User\Database\Factories;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'real_name' => $fakerFa->name,
            'display_name' => $fakerFa->name,
            'code' => rand(111111, 999999),
            'email' => $this->faker->email,
            'password' => $this->faker->password,
        ];
    }

    public function verified(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'meta' => [
                    'mobile_verified' => true,
                    'email_verified' => true,
                ]
            ];
        });
    }

    public function mobileVerified(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'meta' => [
                    'mobile_verified' => true,
                ]
            ];
        });
    }

    public function emailVerified(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'meta' => [
                    'email_verified' => true,
                ]
            ];
        });
    }

    public function withPosition(Position|string $position): Factory
    {
        return $this
            ->has(
                Employee::factory()
                    ->active()
                    ->withPosition($position)
            )
            ->afterCreating(function (User $user) {
                (new EmployeeService($user))
                    ->assignPermissions(
                        $user->employee->position_id,
                        $user->employee->other_positions ?? [],
                    )
                ;
            })
        ;
    }
}
