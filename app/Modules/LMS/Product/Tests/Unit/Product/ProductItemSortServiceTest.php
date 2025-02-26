<?php

namespace App\Modules\LMS\Product\Tests\Unit\Product;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;
use App\Modules\LMS\Product\Services\ProductItemSortService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class ProductItemSortServiceTest extends TestCase
{
    private ProductItemRepository|MockInterface $productItemRepository;
    private ProductItemSortService $productItemSortService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->productItemRepository = Mockery::mock(ProductItemRepository::class);
        $this->productItemSortService = new ProductItemSortService($this->productItemRepository);
    }

    public function test_sort_when_product_item_ids_sorted_is_empty(): void
    {
        // Arrange
        $product = Product::factory()->make(['id' => 1]);
        $chapters = new Collection([
            (object) [
                'id' => 1,
                'parent_id' => null,
                'items' => new Collection([
                    (object) ['id' => 2, 'parent_id' => 1],
                    (object) ['id' => 3, 'parent_id' => 1],
                ]),
            ],
            (object) [
                'id' => 4,
                'parent_id' => null,
                'items' => new Collection([
                    (object) ['id' => 5, 'parent_id' => 4],
                ]),
            ],
        ]);

        // getSortedProductItemIds
        $this->productItemRepository
            ->shouldReceive('newQuery')
            ->once()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('where')
            ->with('product_id', 1)
            ->once()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('where')
            ->with('parent_id', null)
            ->once()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('with')
            ->once()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('orderBy')
            ->twice()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('get')
            ->once()
            ->andReturn($chapters);

        // updateProductItemOrder
        $this->productItemRepository
            ->shouldReceive('newQuery')
            ->once()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('whereIn')
            ->with('id', [1, 2, 3, 4, 5])
            ->once()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('updateAll')
            ->once()
            ->with(Mockery::on(function ($args) {
                return $args['order']->getValue() === DB::raw('CASE WHEN id = 1 THEN 1 WHEN id = 2 THEN 2 WHEN id = 3 THEN 3 WHEN id = 4 THEN 4 WHEN id = 5 THEN 5  END')->getValue() &&
                    $args['parent_id']->getValue() === DB::raw('CASE WHEN id = 1 THEN NULL WHEN id = 2 THEN 1 WHEN id = 3 THEN 1 WHEN id = 4 THEN NULL WHEN id = 5 THEN 4  END')->getValue();
            }));

        // Act
        $this->productItemSortService->sort($product);

        // Assert
        $this->assertTrue(true);
    }

    public function test_sort_when_product_item_ids_sorted_is_provided(): void
    {
        // Arrange
        $product = Product::factory()->make(['id' => 1]);
        $productItemIdsSorted = [
            ['id' => 1, 'parent_id' => null],
            ['id' => 2, 'parent_id' => 1],
            ['id' => 3, 'parent_id' => 1],
        ];

        // updateProductItemOrder
        $this->productItemRepository
            ->shouldReceive('newQuery')
            ->once()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('whereIn')
            ->with('id', [1, 2, 3])
            ->once()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('updateAll')
            ->once()
            ->with(Mockery::on(function ($args) {
                return $args['order']->getValue() === DB::raw('CASE WHEN id = 1 THEN 1 WHEN id = 2 THEN 2 WHEN id = 3 THEN 3  END')->getValue() &&
                    $args['parent_id']->getValue() === DB::raw('CASE WHEN id = 1 THEN NULL WHEN id = 2 THEN 1 WHEN id = 3 THEN 1  END')->getValue();
            }));

        // Act
        $this->productItemSortService->sort($product, $productItemIdsSorted);

        // Assert
        $this->assertTrue(true);
    }

    public function test_sort_when_product_item_ids_sorted_is_empty_and_no_items_exist(): void
    {
        // Arrange
        $product = Product::factory()->make(['id' => 1]);

        // getSortedProductItemIds
        $this->productItemRepository
            ->shouldReceive('newQuery')
            ->once()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('where')
            ->with('product_id', 1)
            ->once()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('where')
            ->with('parent_id', null)
            ->once()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('with')
            ->once()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('orderBy')
            ->twice()
            ->andReturnSelf();

        $this->productItemRepository
            ->shouldReceive('get')
            ->once()
            ->andReturn(new Collection());

        // Act
        $this->productItemSortService->sort($product);

        // Assert
        $this->assertTrue(true);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}