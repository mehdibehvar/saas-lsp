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

abstract class APITestBase extends TestCase implements APITestInterface
{
    public function actingAsGuess(): TestCase
    {
        $this->withHeader('Api-Key', setting('_env_client_web_key'));

        return parent::actingAsGuess();
    }

    public function actingAsClient(?User $user = null): self
    {
        $parent = parent::actingAsClient($user);
        $this->withHeader('Api-Key', setting('_env_client_web_key'));
        $accessToken = $this->user->createToken('auth');

        return $parent
            ->withHeader(
                'Authorization',
                'Bearer ' . $accessToken->plainTextToken
            )
        ;
    }

    public function actingAsAdmin(?User $user = null): self
    {
        $parent = parent::actingAsAdmin($user);
        $this->withHeader('Api-Key', setting('_env_client_web_key'));
        $accessToken = $this->user->createToken('auth');

        return $parent
            ->withHeader(
                'Authorization',
                'Bearer ' . $accessToken->plainTextToken
            )
        ;
    }
}
