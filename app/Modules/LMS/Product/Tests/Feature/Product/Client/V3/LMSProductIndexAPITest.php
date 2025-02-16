<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Client\V3;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Services\FilterBuilderService;
use Tests\APITestBase;
use Tests\APITestInterface;

class LMSProductIndexAPITest extends APITestBase implements APITestInterface
{
    public function test_view_products_successfully()
    {
        // Arrange
        Product::factory()->count(5)->create([
            'type' => $type = ProductType::Offline->value,
            'is_on_sale' => true
        ])->each(function ($product) {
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
            });
        });
        Product::factory()->count(5)->create([
            'type' => ProductType::Webinar->value,
            'is_on_sale' => true
        ]);
        $filter = (new FilterBuilderService())
            ->addComparisonFilter('type', '=', $type)
            ->addComparisonFilter('is_on_sale', '=', true)
            ->includeRelation(['publishedChapters.publishedItems']);

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($filter->getFilters()));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertJsonCount(5, 'result');
        for ($i = 0; $i < 3; $i++) {
            $response->assertJsonCount(3, "result.$i.publishedChapters");
            for ($j = 0; $j < 2; $j++) {
                $response->assertJsonCount(2, "result.$i.publishedChapters.$j.publishedItems");
            }
        }
    }

    private function getRoute(array $filters): string
    {
        return route('lms.product.api.client.v3.product.index', $filters);
    }
}