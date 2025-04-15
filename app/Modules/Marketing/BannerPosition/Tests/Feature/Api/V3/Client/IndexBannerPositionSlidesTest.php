<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Marketing\BannerPosition\Tests\Feature\Api\V3\Client;

use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use Illuminate\Support\Carbon;
use Tests\APITestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class IndexBannerPositionSlidesTest extends APITestBase
{
    public function testCanListBannerPositionSlides(): void
    {
        // Arrange
        $createdSlides = BannerPositionSlides::factory()
            ->count(count: 3)
            ->create()
        ;

        // Act
        $response = $this->actingAsClient()
            ->getJson(uri: $this->getRoute())
        ;

        // Assert
        $this->assertSuccessAPIResponse(response: $response);
        $this->assertEqualsCanonicalizing(
            expected: $createdSlides->pluck('title')->toArray(),
            actual: $response->json('result.*.title')
        );
    }

    public function testBannerPositionSlidesAreSortedBySortOrderByDefault(): void
    {
        // Arrange
        BannerPositionSlides::factory()
            ->count(count: 5)
            ->create()
        ;

        // Act
        $response = $this->actingAsClient()
            ->getJson(uri: $this->getRoute())
        ;

        // Assert
        $sortOrders = collect($response->json(key: 'result'))
            ->pluck(value: 'sort_order')
        ;

        $this->assertSuccessAPIResponse(response: $response);
        $this->assertSame(
            expected: $sortOrders->toArray(),
            actual: $sortOrders->sort()->toArray()
        );
    }

    public function testCanOrderByCustomField(): void
    {
        // Arrange
        BannerPositionSlides::factory()
            ->count(count: 3)
            ->create()
        ;

        // Act
        $response = $this->actingAsClient()
            ->getJson(uri: $this->getRoute([
                'orderBy' => 'id',
            ]))
        ;

        // Assert
        $sortOrders = collect($response->json(key: 'result'))->pluck(value: 'id');

        $this->assertSuccessAPIResponse(response: $response);
        $this->assertSame(
            expected: $sortOrders->toArray(),
            actual: $sortOrders->sort()->toArray()
        );
    }

    public function testCanPaginateBannerPositionSlides(): void
    {
        // Arrange
        BannerPositionSlides::factory()->count(count: 20)->create();
        $pageNumber = 2;

        // Act
        $response = $this->actingAsClient()
            ->getJson(uri: $this->getRoute([
                'page' => $pageNumber,
            ]))
        ;

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertSame(expected: $pageNumber, actual: $response->json('meta.pagination.current_page'));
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

    public function testOnlyDisplayableBannersReturned(): void
    {
        // Arrange
        $mockTime = Carbon::create(2025, 4, 12);
        Carbon::setTestNow($mockTime);

        $slidesWithDateRange = BannerPositionSlides::factory()->count(count: 5)->sequence(
            [
                'is_active' => true,
                'starts_at' => $mockTime->copy()->subDay(),
                'ends_at'   => $mockTime->copy()->addDay(),
            ],
            [
                'is_active' => true,
                'starts_at' => $mockTime->copy()->addDay(),
                'ends_at'   => $mockTime->copy()->addDays(2),
            ],
            [
                'is_active' => true,
                'starts_at' => $mockTime->copy()->subDays(3),
                'ends_at'   => $mockTime->copy()->subDay(),
            ],
            [
                'is_active' => true,
                'starts_at' => $mockTime->copy()->subDay(),
                'ends_at'   => null,
            ],
        )->create();

        // Act
        $response = $this->actingAsClient()
            ->getJson(uri: $this->getRoute())
        ;

        // Assert
        $this->assertSuccessAPIResponse(response: $response);

        $result = collect(value: $response->json('result'));
        $this->assertCount(expectedCount: 3, haystack: $result);

        $result->each(function ($banner): void {
            $this->assertTrue(condition: 1 === $banner['is_active']);
            $this->assertTrue(now()->greaterThanOrEqualTo($banner['starts_at']['main']));

            if (null !== $banner['ends_at']) {
                $this->assertTrue(now()->lessThanOrEqualTo($banner['ends_at']['main']));
            }
        });
        Carbon::setTestNow(null);
    }

    private function getRoute(array $params = []): string
    {
        return route('marketing.bannerposition.api.client.v3.banner-position-slides.index', $params);
    }
}
