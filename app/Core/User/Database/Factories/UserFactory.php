<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\User\Database\Factories;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Database\Eloquent\Factories\Factory;
use ReflectionFunction;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'real_name'    => $fakerFa->name,
            'display_name' => $fakerFa->name,
            'code'         => random_int(111111, 999999),
            'email'        => $this->faker->unique()->email,
            'mobile'       => $fakerFa->mobileNumber(),
            'username'     => $this->faker->unique()->userName,
            'password'     => $this->faker->password,
            'slug'         => $this->faker->unique()->word(),
        ];
    }

    public function verified(): Factory
    {
        return $this->state( function (array $attributes) {
            return [
                'meta' => [
                    'mobile_verified' => true,
                    'email_verified'  => true,
                ],
            ];
        });
    }

    public function mobileVerified(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'meta' => [
                    'mobile_verified' => true,
                ],
            ];
        });
    }

    public function emailVerified(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'meta' => [
                    'email_verified' => true,
                ],
            ];
        });
    }

    public function withPosition(Position|string $position,): Factory
    {
        return $this
            ->has(
                Employee::factory()
                    ->active()
                    ->withPosition($position)
            )
            ->afterCreating(function (User $user) : void {
                (new EmployeeService($user))
                    ->assignPermissions(
                        $user->employee->position_id,
                        $user->employee->other_positions ?? [],
                    );
                $this->syncUserPermissions($user);
            })
            ;
    }

    public function withPermissions(array $permissions): UserFactory
    {
        return $this->state(function (array $attributes) use ($permissions) {
            return [
                'permissions' => $permissions,
            ];
        });
    }

    private function syncUserPermissions(User $user = null): void
    {
        $permissions = collect($this->states)
            ->map(fn($state) => (new ReflectionFunction($state))->getStaticVariables()['permissions'] ?? null)
            ->filter()
            ->first() ?? [];

        if ($permissions) {
            $user?->update([
                'permissions' => array_merge($user->permissions ?? [], $permissions)
            ]);
        }
    }
}
