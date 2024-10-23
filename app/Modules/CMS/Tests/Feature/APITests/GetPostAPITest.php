<?php

use Tests\APITestInterface;
use Tests\APITestBase;

class GetPostAPITest extends APITestBase implements APITestInterface
{
    public function ArrangeData(): self
    {
        return $this;
    }

    public function testHappyCases(): self
    {
        $this->actAsGuess();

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
