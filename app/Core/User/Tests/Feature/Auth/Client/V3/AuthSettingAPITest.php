<?php

namespace App\Core\User\Tests\Feature\Auth\Client\V3;

use Tests\APITestBase;
use Tests\APITestInterface;

class AuthSettingAPITest extends APITestBase implements APITestInterface
{
    /** @test */
    public function get_auth_settings(): void
    {
        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute());

        // Assert
        $response->assertStatus(200);
    }

    private function getRoute(): string
    {
        return route('v3.auth.setting-get');
    }
}
