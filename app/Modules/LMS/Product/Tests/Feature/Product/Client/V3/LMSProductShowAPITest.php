<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Client\V3;

use App\Modules\LMS\Product\Entities\Product;
use Tests\APITestBase;
use Tests\APITestInterface;

class LMSProductShowAPITest extends APITestBase implements APITestInterface
{
    public function testHappyCases()
    {
        // Arrange
        $product = Product::factory()->create();

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute('slug', $product->slug));

        // Assert
        $response->assertStatus(200);
    }

    private function getRoute(string $field, string $slug): string
    {
        return route('lms.product.api.client.v3.product.show', [$field => $slug]);
    }
}