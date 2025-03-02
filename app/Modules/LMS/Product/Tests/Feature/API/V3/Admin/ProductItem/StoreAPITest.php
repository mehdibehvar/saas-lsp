<?php

namespace App\Modules\LMS\Product\Tests\Feature\API\V3\Admin\ProductItem;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Tests\APITestBase;

class StoreAPITest extends APITestBase
{
    public function test_create_a_product_item_in_editor_successfully()
    {
        // Arrange
        $product = Product::factory()->create();
        $chapter = ProductItem::factory()->for($product)->create();
        $data = [
            'product_id' => $product->id,
            'parent_id' => $chapter->id,
            'type' => ProductItemType::Video,
            'title' => 'a video item',
            'description' => 'video item description',
            'is_demo' => false,
            'order' => 2,
        ];

        // Act
        $response = $this->actingAsAdmin()
            ->postJson($this->getRoute(), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas($chapter->getTable(), $data);
    }

    private function getRoute(): string
    {
        return route('lms.product.api.admin.v3.product-item.store');
    }
}