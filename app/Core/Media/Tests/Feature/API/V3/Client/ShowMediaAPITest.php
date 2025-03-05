<?php

namespace App\Core\Media\Tests\Feature\API\V3\Client;

use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Tests\Traits\MediaAssertionsTrait;
use Tests\APITestBase;

class ShowMediaAPITest extends APITestBase
{
    use MediaAssertionsTrait;

    public function test_fetch_media_successfully(): self
    {
        $media = MediaLibrary::factory()->create();
        $mediaData = $this->prepareMediaData($media);

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($media->uuid));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertExactJson([
            'status' => true,
            'result' => $mediaData,
        ]);

        return $this;
    }

    private function getRoute(string $uuid): string
    {
        return route('core.media.api.client.v3.media.show', ['uuid' => $uuid]);
    }
}
