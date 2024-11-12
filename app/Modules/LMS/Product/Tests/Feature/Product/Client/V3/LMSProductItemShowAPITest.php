<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Client\V3;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Tests\APITestBase;
use Tests\APITestInterface;

class LMSProductItemShowAPITest extends APITestBase implements APITestInterface
{
    private ProductItem $productItem;
    public function ArrangeData(): APITestInterface
    {
        $this->user = User::factory()->verified()->create();
        $product = Product::factory()->create();

        Enrollment::factory()
            ->for($product, 'entity')
            ->for($this->user)
            ->create();

        $this->productItem = ProductItem::factory()->for($product)->create();

        return $this;
    }

    public function testHappyCases(): APITestInterface
    {
        // Arrange
        $this->ArrangeData();

        // Act
        $response = $this->actingAsClient($this->user)
            ->getJson($this->getRoute('id', $this->productItem->id));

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

    private function getRoute(string $field, mixed $value): string
    {
        return route('lms.product.api.client.v3.product-item.show', [$field => $value]);
    }
}