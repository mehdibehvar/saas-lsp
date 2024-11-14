<?php

namespace App\Modules\CMS\Tests\Feature\API\V3\Client;

use Tests\APITestBase;
use Tests\APITestInterface;
use Tests\RefreshDatabase;

class GetPostAPITest extends APITestBase implements APITestInterface
{
    //use RefreshDatabase;

    public function ArrangeData(): self
    {
        return $this;
    }

    public function testHappyCases(): self
    {
        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute(78530));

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

    private function getRoute(int $id): string
    {
        return route('cms.api.client.v3.post.show', ['id' => $id]);
    }
}
