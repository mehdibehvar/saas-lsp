<?php
namespace Tests;

class APITestBase extends TestCase
{
    public function actingAsGuess(): TestCase
    {
        $this->withHeader('Api-Key', setting('_env_client_web_key'));

        return parent::actingAsGuess();
    }

    public function actingAsClient(): TestCase
    {
        $this->withHeader('Api-Key', setting('_env_client_web_key'));

        return parent::actingAsClient();
    }
}
