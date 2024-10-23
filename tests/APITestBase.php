<?php
namespace Tests;

class APITestBase extends TestCase
{
    public function actAsGuess(): TestCase
    {
        $this->withHeader('Api-Key', setting('_env_client_web_key'));

        return $this->actAsGuess();
    }

    public function actAsClient(): TestCase
    {
        $this->withHeader('Api-Key', setting('_env_client_web_key'));

        return $this->actAsClient();
    }
}
