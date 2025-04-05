<?php

namespace App\Core\Platform\tests\Feature\API\V3\client;

use App\Core\Platform\Entities\ClientSetting;
use Tests\APITestBase;

class StoreClientSettingTest extends APITestBase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsClient();
    }

    public function testCanCreateClientSetting(): void
    {
        // Arrange
        $data = [
            'key' => 'new_setting',
            'value' => 'new value',
        ];

        // Act
        $response = $this->actingAsClient()
            ->postJson($this->getRoute(), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertEquals(expected: 'new_setting', actual: $response->json('result.key'));
        $this->assertEquals(expected: 'new value', actual: $response->json('result.value'));
    }

    public function testCannotCreateClientSettingWithDuplicateKey(): void
    {
        // Arrange
        ClientSetting::factory()->create([
            'key' => 'existing_key',
        ]);

        $data = [
            'key' => 'existing_key',
            'value' => 'some value',
        ];

        // Act
        $response = $this->actingAsClient()->postJson($this->getRoute(), $data);

        // Assert
        $response->assertStatus(status: 422);
        $response->assertJson([
            'errors' => [
                [
                    'field' => 'key',
                ],
            ],
        ]);
    }

    protected function getRoute(): string
    {
        return route('core.platform.api.client.v3.client-setting.store');
    }
}