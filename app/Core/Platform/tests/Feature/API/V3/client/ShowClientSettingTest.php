<?php

namespace App\Core\Platform\tests\Feature\API\V3\client;

use App\Core\Platform\Entities\ClientSetting;
use App\Utilities\ModelHashId;
use Tests\APITestBase;

class ShowClientSettingTest extends APITestBase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsClient();
    }

    public function testCanShowClientSettingByKey(): void
    {
        // Arrange
        $clientSetting = ClientSetting::factory()->create([
            'key' => 'site_title',
            'value' => 'My Awesome Site',
        ]);

        // Act
        $response = $this->actingAsClient()->getJson($this->getRoute($clientSetting->key));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertEquals('site_title', $response->json('result.key'));
        $this->assertEquals('My Awesome Site', $response->json('result.value'));
    }

    public function testCanShowClientSettingByHashId(): void
    {
        // Arrange
        $clientSetting = ClientSetting::factory()->create([
            'key' => 'logo_url',
            'value' => 'https://example.com/logo.png',
        ]);

        $hashId = ModelHashId::encode($clientSetting->id);

        // Act
        $response = $this->actingAsClient()->getJson($this->getRoute($hashId));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertEquals('logo_url', $response->json('result.key'));
        $this->assertEquals('https://example.com/logo.png', $response->json('result.value'));
    }

    public function testCannotFindNonExistentClientSetting(): void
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