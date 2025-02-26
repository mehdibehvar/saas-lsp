<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Admin\V3;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Tests\APITestBase;

class LMSProductItemSortAPITest extends APITestBase
{
    public function test_move_item_within_same_chapter_updates_order_in_editor_successfully()
    {
        // Arrange
        [$product, $chapters] = $this->createProductWithChaptersWithItems(1, 5);
        $sortedItems = $this->flattenChaptersAndItems($chapters);

        $sortedItems = $this->reorderItems($sortedItems, 1, 5);

        // Act
        $response = $this->actingAsAdmin()
            ->putJson($this->getRoute(), ['product_id' => $product->id, 'items' => $sortedItems]);

        // Assert
        $response->assertSuccessful();
        foreach ($sortedItems as $index => $item) {
            $this->assertDatabaseHas('lms_product_items', [
                'id' => $item['id'],
                'product_id' => $product->id,
                'parent_id' => $item['parent_id'],
                'order' => $index + 1
            ]);
        }
    }

    public function test_move_item_to_another_chapter_updates_order_in_editor_successfully()
    {
        // Arrange
        [$product, $chapters] = $this->createProductWithChaptersWithItems(2, 5);
        $sortedItems = $this->flattenChaptersAndItems($chapters);

        $sortedItems = $this->reorderItems(
            $sortedItems,
            10,
            1,
            $chapters->get(0)->id
        );

        // Act
        $response = $this->actingAsAdmin()
            ->putJson($this->getRoute(), ['product_id' => $product->id, 'items' => $sortedItems]);

        // Assert
        $response->assertSuccessful();
        foreach ($sortedItems as $index => $item) {
            $this->assertDatabaseHas('lms_product_items', [
                'id' => $item['id'],
                'product_id' => $product->id,
                'parent_id' => $item['parent_id'],
                'order' => $index + 1
            ]);
        }
    }

    private function getRoute(): string
    {
        return route('lms.product.api.admin.v3.product-item.sort');
    }

    private function createProductWithChaptersWithItems(int $chapterCount, int $itemCountPerChapter): array
    {
        $product = Product::factory()->create();
        $order = 0;

        $chapters = ProductItem::factory()
            ->count($chapterCount)
            ->for($product)
            ->chapter()
            ->state(new Sequence(
                fn ($sequence) => ['order' => ++$order]
            ))
            ->create()
            ->each(function ($chapter) use ($product, $itemCountPerChapter, &$order) {
                ProductItem::factory()
                    ->for($product)
                    ->for($chapter, 'parent')
                    ->count($itemCountPerChapter)
                    ->state(new Sequence(
                        fn ($sequence) => ['order' => ++$order]
                    ))
                    ->video()
                    ->create();
            });

        return [$product, $chapters];
    }

    private function flattenChaptersAndItems(Collection $chapters): array
    {
        $sortedItems = [];

        $chapters->each(function ($chapter) use (&$sortedItems) {
            $sortedItems[] = ['id' => $chapter->id, 'parent_id' => $chapter->parent_id];
            $chapter->items->each(function ($item) use (&$sortedItems) {
                $sortedItems[] = ['id' => $item->id, 'parent_id' => $item->parent_id];
            });
        });

        return $sortedItems;
    }

    private function reorderItems(array $items, int $fromIndex, int $toIndex, ?int $newParentId = null): array
    {
        if (!isset($items[$fromIndex])) {
            throw new \InvalidArgumentException("آیتم با ایندکس {$fromIndex} وجود ندارد.");
        }
        if (!isset($items[$toIndex])) {
            throw new \InvalidArgumentException("مقصد با ایندکس {$toIndex} وجود ندارد.");
        }

        if ($newParentId !== null) {
            $items[$fromIndex]['parent_id'] = $newParentId;
        }

        $itemToMove = $items[$fromIndex];
        array_splice($items, $fromIndex, 1);
        array_splice($items, $toIndex, 0, [$itemToMove]);

        foreach ($items as $index => &$item) {
            $item['order'] = $index + 1;
        }

        return $items;
    }
}