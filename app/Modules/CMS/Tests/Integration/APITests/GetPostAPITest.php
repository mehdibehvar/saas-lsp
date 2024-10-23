<?php

use Tests\APITestInterface;
use Tests\IntegrationTestBase;

class GetPostAPITest extends IntegrationTestBase implements APITestInterface
{
    public function ArrangeData(): self
    {
        return $this;
    }

    public function testHappyCases(): self
    {
        $this->withHeader('Api-Key', setting('_env_client_web_key'));

        // $response = $this->getJson(route('cms.api.client.v3.post.show', ['id' => 0]));

        // $response->assertStatus(404);

        // Act
        $response = $this->getJson(route('cms.api.client.v3.post.show', ['id' => 78530]));
        // Assert
        $response->assertStatus(200);

        return $this;
    }

    public function testInvalidInput(): self
    {

        return $this;
    }

    public function testAuthentication(): self
    {

        return $this;
    }

    public function testEdgeCases(): self
    {

        return $this;
    }

    public function testPerformance(): self
    {

        return $this;
    }

    public function testSecurity(): self
    {

        return $this;
    }

}
