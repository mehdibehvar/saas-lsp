<?php

namespace App\Core\Platform\tests\Feature\API\V3\Client;

use App\Core\Platform\Entities\ClientSetting;
use App\Utilities\ModelHashId;
use Tests\APITestBase;

class ShowClientSettingTest extends APITestBase
{

    public function testCanShowClientSettingByKey(): void
    {
        // Arrange
        $this->actingAsClient();
        $clientSetting = ClientSetting::factory()->create();

        // Act
        $response = $this->getJson($this->getRoute($clientSetting->key));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertEquals($clientSetting->key, $response->json('result.key'));
        $this->assertEquals($clientSetting->value, $response->json('result.value'));
    }

    public function testCanShowClientSettingByHashId(): void
    {
        // Arrange
        $this->actingAsClient();
        $clientSetting = ClientSetting::factory()->create();

        $hashId = ModelHashId::encode($clientSetting->id);

        // Act
        $response = $this->getJson($this->getRoute($hashId));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertEquals($clientSetting->key, $response->json('result.key'));
        $this->assertEquals($clientSetting->value, $response->json('result.value'));
    }

    public function testGetClientSettingWithInvalidKey(): void
    {
        // Act
        $response = $this->actingAsClient()->getJson($this->getRoute('non_existent_key'));

        // Assert
        $response->assertNotFound();
    }

    protected function getRoute(string $identifier, string $field = null): string
    {
        return route('core.platform.api.client.v3.client-setting.show',[
            'identifier' => $identifier,
            'field' => $field,
        ]);
    }
}