<?php

namespace App\Core\Media\Tests\Feature\API\V3\Client;

use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Entities\MediaLibrary;
use Tests\APITestBase;
use Tests\APITestInterface;
use Tests\RefreshDatabase;

class ShowMediaAPITest extends APITestBase implements APITestInterface
{
    use RefreshDatabase;

    private readonly MediaEntityContract $mediaEntity;

    public function ArrangeData(): self
    {
        $this->mediaEntity = MediaLibrary::factory()->create();
        return $this;
    }

    public function testHappyCases(): self
    {
        self::ArrangeData();

        dd($this->mediaEntity);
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
