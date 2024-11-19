<?php
namespace Tests;

class APITestBase extends TestCase
{
    public function actingAsGuess(): TestCase
    {
        $this->withHeader('Api-Key', setting('_env_client_web_key'));

        return parent::actingAsGuess();
    }

    public function actingAsClient(): self
    {
        $parent = parent::actingAsClient();
        $this->withHeader('Api-Key', setting('_env_client_web_key'));
        $accessToken = $this->user->createToken('auth');

        return $parent
            ->withHeader(
                'Authorization',
                'Bearer '.$accessToken->plainTextToken
            )
        ;
    }

    public function actingAsAdmin(): self
    {
        $parent  = parent::actingAsAdmin();
        $this->withHeader('Api-Key', setting('_env_client_web_key'));
        $accessToken = $this->user->createToken('auth');

        return $parent
            ->withHeader(
                'Authorization',
                'Bearer '.$accessToken->plainTextToken
            )
        ;
    }
}
