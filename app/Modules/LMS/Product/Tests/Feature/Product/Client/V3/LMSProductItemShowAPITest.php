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
    public function testHappyCases()
    {
        // Arrange
        $user = User::factory()->verified()->create();
        $product = Product::factory()->create();

        Enrollment::factory()
            ->for($product, 'entity')
            ->for($user)
            ->create();

        $productItem = ProductItem::factory()->for($product)->create();

        // Act
        $response = $this->actingAsClient($user)
            ->getJson($this->getRoute('id', $productItem->id));

        // Assert
        $response->assertStatus(200);
    }

    private function getRoute(string $field, mixed $value): string
    {
        return route('lms.product.api.client.v3.product-item.show', [$field => $value]);
    }
}