<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Client\V3;

use Tests\APITestBase;
use Tests\APITestInterface;

class LMSProductItemIndexAPITest extends APITestBase implements APITestInterface
{
    public function ArrangeData(): APITestInterface
    {
        return $this;
    }

    public function testHappyCases(): APITestInterface
    {
        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute());

        // Assert
        $response->assertStatus(200);

        return $this;
    }

    public function testInvalidInput(): APITestInterface
    {
        return $this;
    }

    public function testAuthentication(): APITestInterface
    {
        return $this;
    }

    public function testEdgeCases(): APITestInterface
    {
        return $this;
    }

    public function testPerformance(): APITestInterface
    {
        return $this;
    }

    public function testSecurity(): APITestInterface
    {
        return $this;
    }

    private function getRoute(): string
    {
        return route('lms.product.api.client.v3.product-item.index');
    }
}