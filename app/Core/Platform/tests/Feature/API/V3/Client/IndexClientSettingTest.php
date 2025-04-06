<?php

namespace App\Core\Platform\tests\Feature\API\V3\Client;

use App\Core\Platform\Entities\ClientSetting;
use Tests\APITestBase;

class IndexClientSettingTest extends APITestBase
{

    public function testCanListClientSettings(): void
    {
        // Arrange
        $this->actingAsClient();
        $createdSettings = ClientSetting::factory()->count(3)->create();

        // Act
        $response = $this->getJson($this->getRoute());

        // Assert
        $this->assertSuccessAPIResponse(response: $response);
        $this->assertSame(
            expected: $createdSettings->pluck('key', 'value')->toArray(),
            actual: collect($response->json('result'))->pluck('key', 'value')->toArray()
        );
    }

    public function testCanPaginateClientSettings(): void
    {
        // Arrange
        $this->actingAsClient();
        ClientSetting::factory()->count(20)->create();

        // Act
        $response = $this->getJson($this->getRoute(['page' => 2]));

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