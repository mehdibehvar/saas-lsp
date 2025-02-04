<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Admin\V3;

use App\Modules\LMS\Product\Entities\ProductItem;
use Tests\APITestBase;
use Tests\APITestInterface;

class LMSProductItemUpdateAPITest extends APITestBase implements APITestInterface
{
    public function test_update_product_item_in_editor_successfully()
    {
        // Arrange
        $item = ProductItem::factory()->create();
        $data = ['title' => 'test title', 'description' => 'test description', 'is_demo' => true, 'order' => 5];

        // Act
        $response = $this->actingAsAdmin()
            ->putJson($this->getRoute($item->id), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas($item->getTable(), ['id' => $item->id] + $data);
    }

    public function test_toggle_published_product_item_in_editor_successfully()
    {
        // Arrange
        $item = ProductItem::factory()->create(['published_at' => now()]);

        // Act
        $response = $this->actingAsAdmin()
            ->putJson($this->getRoute($item->id), ['published_at' => null]);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertJsonPath('result.published_at', null);
        $response->assertJsonPath('result.is_published', false);
        $this->assertDatabaseHas($item->getTable(), ['id' => $item->id, 'published_at' => null]);
    }

    public function test_scheduled_product_item_in_editor_successfully()
    {
        // Arrange
        $item = ProductItem::factory()->create(['scheduled_for' => null]);
        $now = now()->addDays(5)->toDateTimeString();

        // Act
        $response = $this->actingAsAdmin()
            ->putJson($this->getRoute($item->id), ['scheduled_for' => $now]);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas($item->getTable(), ['id' => $item->id, 'scheduled_for' => $now]);
    }

    private function getRoute(int $id): string
    {
        return route('lms.product.api.admin.v3.product-item.update', ['id' => $id]);
    }
}