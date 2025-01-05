<?php

namespace App\Modules\LMS\Product\Tests\Feature\Product\Client\V3;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Tests\APITestBase;
use Tests\APITestInterface;

class LMSProductShowAPITest extends APITestBase implements APITestInterface
{
    public function test_view_product_for_guest_successfully()
    {
        // Arrange
        $product = Product::factory()->create();

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute('slug', $product->slug));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertEquals($response->json('resume_item'), null);
        $this->assertEquals($response->json('enrollment'), null);
    }

    public function test_view_product_for_user_has_enrolled_successfully()
    {
        // Arrange
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $enrollment = Enrollment::factory()->for($user)->for($product, 'entity')->create();

        $firstItem = null;
        for ($i = 0; $i < 6; $i++) {
            if ($i%3 === 0) {
                $chapter = ProductItem::factory()
                    ->for($product)
                    ->chapter()
                    ->create(['order' => $i + 1]);
            } else {
                $item = ProductItem::factory()
                    ->for($product)
                    ->for($chapter, 'parent')
                    ->video()
                    ->create(['order' => $i + 1]);

                if (!$firstItem) {
                    $firstItem = $item;
                }
            }
        }

        // Act
        $response = $this->actingAsClient($user)
            ->getJson($this->getRoute('slug', $product->slug));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertEquals($response->json('result.locked'), false);
        $this->assertEquals($response->json('result.resume_item.id'), $firstItem->id);
        $this->assertEquals($response->json('result.resume_item.locked'), false);
        $this->assertEquals($response->json('result.enrollment.id'), $enrollment->id);
    }

    private function getRoute(string $field, string $slug): string
    {
        return route('lms.product.api.client.v3.product.show', [$field => $slug]);
    }
}