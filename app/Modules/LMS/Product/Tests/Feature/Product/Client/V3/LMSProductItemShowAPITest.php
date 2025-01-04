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
    public function test_dont_access_to_view_product_item_for_none_user()
    {
        // Arrange
        $productItem = ProductItem::factory()->for(Product::factory())->create();

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute('id', $productItem->id));

        // Assert
        $response->assertStatus(403);
    }

    public function test_dont_access_item_for_non_enrolled_user()
    {
        // Arrange
        $user = User::factory()->verified()->create();
        $product = Product::factory()->create();

        $productItem = ProductItem::factory()->for($product)->create();

        // Act
        $response = $this->actingAsClient($user)
            ->getJson($this->getRoute('id', $productItem->id));

        // Assert
        $response->assertStatus(403);
    }

    public function test_dont_access_item_for_enrolled_user()
    {
        // Arrange
        $user = User::factory()->verified()->create();
        $product = Product::factory()->create();

        Enrollment::factory()->for($product, 'entity')->for($user)->create();

        $productItem = ProductItem::factory()->for($product)->create();

        // Act
        $response = $this->actingAsClient($user)
            ->getJson($this->getRoute('id', $productItem->id));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertEquals($response->json('result.locked'), false);
        $this->assertEquals($response->json('result.id'), $productItem->id);
    }

    private function getRoute(string $field, mixed $value): string
    {
        return route('lms.product.api.client.v3.product-item.show', [$field => $value]);
    }
}