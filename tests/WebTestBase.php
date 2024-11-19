<?php

namespace Tests;

class WebTestBase extends TestCase
{
    public function actingAsClient(): self
    {
        $parent = parent::actingAsClient();
        $accessToken = $this->user->createToken('auth');

        return $parent
            ->disableCookieEncryption()
            ->withCookie(
                'token',
                $accessToken->plainTextToken
            )
        ;
    }

    public function actingAsAdmin(): self
    {
        $parent = parent::actingAsAdmin();
        $accessToken = $this->user->createToken('auth');

        return $parent
            ->disableCookieEncryption()
            ->withCookie(
                'token',
                $accessToken->plainTextToken
            )
        ;
    }
}
