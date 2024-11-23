<?php

namespace App\Core\Media\Tests\Feature\API\V3\Client;

use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Tests\Traits\MediaAssertionsTrait;
use Tests\APITestBase;
use Tests\APITestInterface;
use Tests\RefreshDatabase;

class ShowMediaAPITest extends APITestBase implements APITestInterface
{
//    use RefreshDatabase;
    use MediaAssertionsTrait;

    private readonly MediaEntityContract $media;

    public function ArrangeData(): self
    {
        $this->media = MediaLibrary::factory()->create();
        return $this;
    }

    public function testHappyCases(): self
    {
        self::ArrangeData();
        $mediaData = $this->prepareMediaData($this->media);

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($this->media->uuid));

        // Assert
        $response->assertStatus(200);
        $response->assertExactJson([
            'status' => true,
            'result' => $mediaData,
        ]);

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

    private function getRoute(string $uuid): string
    {
        return route('core.media.api.client.v3.media.show', ['uuid' => $uuid]);
    }
}
