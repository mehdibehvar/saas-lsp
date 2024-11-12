<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Client\V3;

use App\Modules\LMS\Product\Entities\Product;
use Tests\APITestBase;
use Tests\APITestInterface;

class LMSProductShowAPITest extends APITestBase implements APITestInterface
{
    private Product $product;

    public function ArrangeData(): APITestInterface
    {
        $this->product = Product::factory()->create();
        return $this;
    }

    public function testHappyCases(): APITestInterface
    {
        // Arrange
        $this->ArrangeData();

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute('slug', $this->product->slug));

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

    private function getRoute(string $field, string $slug): string
    {
        return route('lms.product.api.client.v3.product.show', [$field => $slug]);
    }
}