<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Client\V3;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Services\FilterBuilderService;
use Tests\APITestBase;
use Tests\APITestInterface;

final class LMSProductItemIndexAPITest extends APITestBase implements APITestInterface
{
    public function test_dont_access_items_for_non_enrolled_users()
    {
        // Arrange
        $product = Product::factory()->create();
        ProductItem::factory()
            ->count(5)
            ->for($product)
            ->chapter()
            ->create()
            ->each(function ($chapter) use ($product) {
                ProductItem::factory()
                    ->for($product)
                    ->for($chapter, 'parent')
                    ->video()
                    ->create();
            });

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
        $product2 = Product::factory()->create();
        ProductItem::factory()
            ->count(5)
            ->for($product1)
            ->chapter()
            ->create()
            ->each(function ($chapter) use ($product1) {
                ProductItem::factory()
                    ->for($product1)
                    ->for($chapter, 'parent')
                    ->count(3)
                    ->video()
                    ->create();
            });
        ProductItem::factory()->count(5)->for($product2)->chapter()->create();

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
}