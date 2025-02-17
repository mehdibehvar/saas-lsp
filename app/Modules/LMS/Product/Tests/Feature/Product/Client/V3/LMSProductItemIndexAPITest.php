<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Client\V3;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Services\FilterBuilderService;
use Tests\APITestBase;

final class LMSProductItemIndexAPITest extends APITestBase
{
    public function test_dont_access_items_for_non_enrolled_users()
    {
        // Arrange
        $product = Product::factory()->create();
        $this->createItemsForProduct($product, 5, 1);

        $filter = (new FilterBuilderService())
            ->otherParams('product_id', $product->id)
            ->addComparisonFilter('type', '=', 2)
            ->addComparisonFilter('is_on_sale', '=', true)
            ->includeRelation(['chapter.product']);

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($filter->getFilters()));

        // Assert
        $response->assertStatus(403);
    }

    public function test_access_items_for_enrolled_users()
    {
        // Arrange
        $user = User::factory()->create();
        $product1 = Product::factory()->has(Enrollment::factory()->for($user))->create();
        $this->createItemsForProduct($product1, 5, 3);
        $product2 = Product::factory()->create();
        $this->createItemsForProduct($product2, 5, 3);

        $filter = (new FilterBuilderService())
            ->otherParams('product_id', $product1->id)
            ->addComparisonFilter('type', '=', 2)
            ->addComparisonFilter('is_on_sale', '=', true)
            ->includeRelation(['parent.product']);

        // Act
        $response = $this->actingAsClient($user)
            ->getJson($this->getRoute($filter->getFilters()));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertJsonCount(15, 'result');
        $response->assertJsonStructure([
            'result' => [
                '*' => [
                    'parent' => [
                        'product'
                    ]
                ]
            ]
        ]);
    }

    private function getRoute(array $filters = []): string
    {
        return route('lms.product.api.client.v3.product-item.index', $filters);
    }

    public function createItemsForProduct(Product $product, int $chapterCount, int $itemCount): void
    {
        ProductItem::factory()
            ->count($chapterCount)
            ->for($product)
            ->chapter()
            ->create()
            ->each(function ($chapter) use ($product, $itemCount) {
                ProductItem::factory()
                    ->count($itemCount)
                    ->for($product)
                    ->for($chapter, 'parent')
                    ->video()
                    ->create();
            });
    }
}