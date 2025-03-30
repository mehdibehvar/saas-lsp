<?php

namespace App\Core\Platform\tests\Feature\API\V3\client;

use App\Core\Platform\Entities\ClientSetting;
use Tests\APITestBase;

class IndexClientSettingTest extends APITestBase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsClient();
    }

    public function testCanListClientSettings(): void
    {
        // Arrange
        ClientSetting::factory()->count(3)->create();

        // Act
        $response = $this->actingAsClient()
            ->getJson($this->getRoute());

        // Assert
        $this->assertSuccessAPIResponse($response);
    }

    public function testCanPaginateClientSettings(): void
    {
        // Arrange
        ClientSetting::factory()->count(20)->create();

        // Act
        $response = $this->actingAsClient()->getJson($this->getRoute([
            'page' => 2,
        ]));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertSame(2, $response->json('meta.pagination.current_page'));
        $response->assertJsonStructure([
                'meta' => [
                    'pagination' => [
                        'total',
                        'count',
                        'per_page',
                        'current_page',
                        'total_pages',
                        'links',
                    ],
                ],
        ]);
    }

    protected function getRoute(array $params = []): string
    {
        return route('core.platform.api.client.v3.client-setting.index', $params);
    }
}