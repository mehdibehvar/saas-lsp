<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Admin\V3;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Services\FilterBuilderService;
use Tests\APITestBase;
use Tests\APITestInterface;

class LMSProductShowAPITest extends APITestBase implements APITestInterface
{
    public function test_fetch_product_with_items_in_editor_successfully()
    {
        // Arrange
        $product = Product::factory()->create([
            'type' => $type = ProductType::Offline->value,
            'is_on_sale' => true
        ]);
        ProductItem::factory()->create([
            'product_id' => $product->id,
            'type' => ProductItemType::Heading,
        ]);
        $chapters = ProductItem::factory()->count(3)->create([
            'product_id' => $product->id,
            'type' => ProductItemType::Chapter,
        ]);
        $chapters->each(function ($chapter) use ($product) {
            ProductItem::factory(2)->create([
                'product_id' => $product->id,
                'parent_id' => $chapter->id,
                'type' => ProductItemType::Video,
            ]);
            ProductItem::factory()->create([
                'product_id' => $product->id,
                'parent_id' => $chapter->id,
                'type' => ProductItemType::Quiz,
            ]);
            ProductItem::factory()->create([
                'product_id' => $product->id,
                'parent_id' => $chapter->id,
                'type' => ProductItemType::Kata,
            ]);
        });
        $filter = (new FilterBuilderService())
            ->includeRelation(['chaptersAndHeadings.items'])
            ->withCountRelation(['chaptersAndHeadings.items.media']);

        // Act
        $response = $this->actingAsAdmin()
            ->getJson($this->getRoute($product->id, $filter->getFilters()));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertJsonStructure([
            'result' => [
                'upload_types',
                'item_types',
                'chaptersAndHeadings' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'type',
                        'order',
                        'is_published',
                        'items' => [
                            '*' => [
                                'id',
                                'title',
                                'description',
                                'type',
                                'order',
                                'is_published',
                                'media_count'
                            ]
                        ]
                    ],
                ],
            ],
        ]);
        $response->assertJsonCount(4, 'result.chaptersAndHeadings');
        $response->assertJsonCount(12, 'result.chaptersAndHeadings.*.items.*');
    }

    private function getRoute(int $id, array $filters): string
    {
        return route('lms.product.api.admin.v3.product.show', ['id' => $id] + $filters);
    }
}