<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Admin\V3;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Tests\APITestBase;
use Tests\APITestInterface;

class LMSProductItemImportChapterAPITest extends APITestBase implements APITestInterface
{
    public function test_import_chapter_product_item_in_editor_successfully()
    {
        // Arrange
        $product = Product::factory()->create();
        ProductItem::factory()->for($product)->count(5)->create();
        $chapter = ProductItem::factory()->chapter()->create();
        $items = ProductItem::factory()->for($chapter, 'parent')->video()->count(5)->create();

        // Act
        $response = $this->actingAsAdmin()
            ->putJson($this->getRoute(), ['product_id' => $product->id, 'chapters' => [$chapter->id]]);

        // Assert
        $response->assertOk();
        $this->assertEquals($product->items()->count(), 11);
        $response->assertJsonCount(1, 'result');
        $response->assertJsonCount(5, 'result.0.items');

        foreach ($items as $item) {
            $this->assertDatabaseHas($item->getTable(), ['title' => $item->title, 'product_id' => $product->id]);
        }
    }

    private function getRoute(): string
    {
        return route('lms.product.api.admin.v3.product-item.importChapter');
    }
}