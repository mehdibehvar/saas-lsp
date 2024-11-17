<?php

namespace Tests;

use App\Core\User\Entities\User;
use Faker\Factory;
use Faker\Generator;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    public User $user;

    public function actingAsGuess(): self
    {
        return $this;
    }

    public function actingAsClient(): self
    {
        $this->user = User::factory()->verified()->create();

        return $this->actingAs($this->user);
    }

    public function actingAsAdmin(): self
    {
        $this->user = User::factory()
            ->verified()
            ->withPosition('manager')
            ->create();

        return $this->actingAs($this->user);
    }
}
