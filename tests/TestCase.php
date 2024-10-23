<?php

namespace Tests;

use App\Core\User\Entities\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    public User $user;

    public function actAsGuess(): self
    {
        return $this;
    }

    public function actAsClient(): self
    {
        $this->user = User::factory()->verifed()->create();

        return $this;
    }

    public function actAsAdmin(): self
    {
        $this->user = User::factory()
            ->verifed()
            ->withPosition('manager')
            ->create();

        return $this;
    }
}
