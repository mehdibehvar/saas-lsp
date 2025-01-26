<?php

declare(strict_types=1);

namespace App\Modules\LMS\Product\Tests\Feature\Product\Client\V3;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Tests\APITestBase;
use Tests\APITestInterface;
use Tests\V3Filter;

class LMSProductShowAPITest extends APITestBase implements APITestInterface
{
    public function testViewProductForGuestSuccessfully()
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

    public function testViewProductForUserHasEnrolledSuccessfully()
    {
        // Arrange
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $enrollment = Enrollment::factory()->for($user)->for($product, 'entity')->create();

        $firstItem = null;
        for ($i = 0; $i < 6; $i++) {
            if ($i % 3 === 0) {
                $chapter = ProductItem::factory()
                    ->for($product)
                    ->chapter()
                    ->create([
                        'order' => $i + 1,
                    ]);
            } else {
                $item = ProductItem::factory()
                    ->for($product)
                    ->for($chapter, 'parent')
                    ->video()
                    ->create([
                        'order' => $i + 1,
                    ]);

                if (! $firstItem) {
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

    public function testProductReturns404WhenDontListIsTrue()
    {
        // Arrange
        $product = Product::factory()->create([
            'dont_list' => true,
        ]);

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute('slug', $product->slug));

        // Assert
        $response->assertStatus(404);
    }

    public function testProductIgnoresDontListWhenKeyIsProvided()
    {
        // Arrange
        $product = Product::factory()->create([
            'dont_list' => true,
        ]);
        $filter = V3Filter::new()
            ->otherParams('check_dont_list', false);

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute('slug', $product->slug, $filter->all()));

        // Assert
        $this->assertSuccessAPIResponse($response);
    }

    private function getRoute(string $field, string $slug, array $filters = []): string
    {
        return route('lms.product.api.client.v3.product.show', [
            $field => $slug,
        ] + $filters);
    }
}
