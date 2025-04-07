<?php

namespace App\Modules\Marketing\BannerPosition\Tests\Feature\Api\V3\Client;

use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use Tests\APITestBase;

class IndexBannerPositionSlidesTest extends APITestBase
{
    public function testCanListBannerPositionSlides(): void
    {
        // Arrange
        $createdSlides = BannerPositionSlides::factory()
            ->count(count: 3)
            ->create();

        // Act
        $response = $this->actingAsClient()
            ->getJson(uri: $this->getRoute());

        // Assert
        $this->assertSuccessAPIResponse(response: $response);
        $this->assertSame(
            expected: $createdSlides->pluck('title','is_active')->toArray(),
            actual: collect($response->json('result'))->pluck('title','is_active')->toArray()
        );
    }

    public function testBannerPositionSlidesAreSortedBySortOrderByDefault(): void
    {
        // Arrange
        BannerPositionSlides::factory()
            ->count(count: 5)
            ->create();

        // Act
        $response = $this->actingAsClient()
            ->getJson(uri: $this->getRoute());

        // Assert
        $sortOrders = collect($response->json(key: 'data'))
            ->pluck(value: 'sort_order');

        $this->assertSuccessAPIResponse(response: $response);
        $this->assertEquals(
            expected: $sortOrders->sort()->values(),
            actual: $sortOrders
        );
    }

    public function testCanOrderByCustomField(): void
    {
        // Arrange
        BannerPositionSlides::factory()
            ->count(count: 3)
            ->create();

        // Act
        $response = $this->actingAsClient()
            ->getJson(uri: $this->getRoute(['orderBy' => 'id']));

        // Assert
        $sortOrders = collect($response->json(key: 'result'))->pluck(value: 'id');

        $this->assertSuccessAPIResponse(response: $response);
        $this->assertEquals(
            expected: $sortOrders->sort(),
            actual: $sortOrders
        );
    }

    public function testCanPaginateBannerPositionSlides(): void
    {
        // Arrange
        BannerPositionSlides::factory()->count(count: 20)->create();

        // Act
        $response = $this->actingAsClient()
            ->getJson(uri: $this->getRoute(['page' => 2]));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertSame(expected: 2, actual: $response->json('meta.pagination.current_page'));
        $response->assertJsonStructure([
            'meta' => [
                'pagination' => [
                    'total',
                    'count',
                    'per_page',
                    'current_page',
                    'total_pages',
                    'links',
                ],
            ],
        ]);
    }

    private function getRoute(array $params = []): string
    {
        return route('marketing.bannerposition.api.client.v3.banner-position-slides.index', $params);
    }
}