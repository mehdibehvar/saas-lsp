<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Admin\V3;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Services\FilterBuilderService;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\APITestBase;
use Tests\APITestInterface;

class LMSProductItemIndexAPITest extends APITestBase implements APITestInterface
{
    use WithFaker;

    public function test_filter_on_chapters_in_editor_successfully()
    {
        // Arrange
        $product = Product::factory()->create();
        ProductItem::factory()->for($product)->chapter()->count(5)->create(['title' => $title = 'test']);
        ProductItem::factory()->for($product)->count(5)->create();
        ProductItem::factory()->count(5)->chapter()->create(['title' => $title.$this->faker->sentence()]);

        $filter = (new FilterBuilderService())
            ->addComparisonFilter('product_id', '!=', $product->id)
            ->addComparisonFilter('type', '=', 1)
            ->addSearchFilter('title', $title);

        // Act
        $response = $this->actingAsAdmin()
            ->getJson($this->getRoute($filter->getFilters()));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertJsonCount(5, 'result');
    }

    private function getRoute(array $filters = []): string
    {
        return route('lms.product.api.admin.v3.product-item.index', $filters);
    }
}