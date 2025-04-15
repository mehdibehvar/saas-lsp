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

namespace Tests;

use App\Core\User\Entities\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use DatabaseTransactions;

    public User $user;

    public function actingAsGuess(): self
    {
        return $this;
    }

    public function actingAsClient(?User $user = null, string $positionName = 'user'): self
    {
        if (null === $user) {
            $user = $this->createUser($positionName);
        }
        $this->user = $user;

        return $this->actingAs($this->user);
    }

    public function actingAsAdmin(?User $user = null): self
    {
        if (null === $user) {
            $user = $this->createPlatformOwner();
        }
        $this->user = $user;

        return $this->actingAs($this->user);
    }

    public function createPlatformOwner(): User
    {
        return $this->createUser('platform_owner');
    }

    public function createUser(string $positionName = 'user', array $userData = []): User
    {
        $factory = User::factory();

        if (! empty($userData)) {
            $factory = $factory->state($userData);
        }

        return $factory
            ->verified()
            ->withPosition($positionName)
            ->create()
            ->refresh()
        ;
    }
}
