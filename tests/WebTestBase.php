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

use App\Core\User\Entities\PersonalAccessToken;
use App\Core\User\Entities\User;

abstract class WebTestBase extends TestCase implements WebTestInterface
{
    protected PersonalAccessToken $accessToken;

    public function actingAsClient(?User $user = null, string $positionName = 'user'): self
    {
        $parent            = parent::actingAsClient($user, $positionName);
        $accessToken       = $this->user->createToken('auth');
        $this->accessToken = PersonalAccessToken::findToken($accessToken->plainTextToken);

        return $parent
            ->disableCookieEncryption()
            ->withCookie(
                'token',
                $accessToken->plainTextToken
            )
        ;
    }

    public function actingAsAdmin(?User $user = null): self
    {
        $parent            = parent::actingAsAdmin($user);
        $accessToken       = $this->user->createToken('auth');
        $this->accessToken = PersonalAccessToken::findToken($accessToken->plainTextToken);

        return $parent
            ->disableCookieEncryption()
            ->withCookie(
                'token',
                $accessToken->plainTextToken
            )
        ;
    }
}
