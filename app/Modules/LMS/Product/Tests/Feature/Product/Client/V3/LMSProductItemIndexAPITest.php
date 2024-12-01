<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Client\V3;

use Tests\APITestBase;
use Tests\APITestInterface;

class LMSProductItemIndexAPITest extends APITestBase implements APITestInterface
{
    public function testHappyCases()
    {
        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute());

        // Assert
        $response->assertStatus(200);
    }

    private function getRoute(): string
    {
        return route('lms.product.api.client.v3.product-item.index');
    }
}