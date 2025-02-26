<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Admin\V3;

use App\Exceptions\HttpStatusCodeEnum;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Tests\APITestBase;

class LMSProductItemDeleteAPITest extends APITestBase
{
    public function test_delete_product_item_in_editor_successfully()
    {
        // Arrange
        list($product, $items) = $this->createProductWithItems(10);

        $deletedItem = $items->get(5);

        // Act
        $response = $this->actingAsAdmin()
            ->deleteJson($this->getRoute($deletedItem->id));

        // Assert
        $response->assertOk();
        $this->assertEquals($product->items()->count(), 9);
        $this->assertSoftDeleted($deletedItem->getTable(), ['id' => $deletedItem->id]);
        foreach ($product->items as $index => $item) {
            $this->assertDatabaseHas($item->getTable(), ['id' => $item->id, 'order' => $index + 1, 'deleted_at' => null]);
        }
    }

    public function test_can_not_delete_published_product_item_in_editor()
    {
        // Arrange
        list($product, $items) = $this->createProductWithItems(10, now()->toDateTimeString());

        $deletedItem = $items->get(5);

        // Act
        $response = $this->actingAsAdmin()
            ->deleteJson($this->getRoute($deletedItem->id));

        // Assert
        $response->assertStatus(HttpStatusCodeEnum::HTTP_PRECONDITION_REQUIRED->value);
        $response->assertJsonPath('message', __('product::errors.can_not_delete_published_item'));
    }

    private function getRoute(int $id): string
    {
        return route('lms.product.api.admin.v3.product-item.delete', ['id' => $id]);
    }

    private function createProductWithItems(int $count, ?string $publishedAt = null): array
    {
        $product = Product::factory()->create();
        $items = ProductItem::factory()
            ->count($count)
            ->sequence(...array_map(fn ($index) => ['order' => $index], range(1, 10)))
            ->create([
                'product_id' => $product->id,
                'published_at' => $publishedAt
            ]);
        return array($product, $items);
    }
}