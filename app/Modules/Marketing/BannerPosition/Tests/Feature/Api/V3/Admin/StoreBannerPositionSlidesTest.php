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

namespace App\Modules\Marketing\BannerPosition\Tests\Feature\Api\V3\Admin;

use App\Modules\Marketing\BannerPosition\Entities\BannerPosition;
use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use Tests\APITestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class StoreBannerPositionSlidesTest extends APITestBase
{
    use WithFaker;

    public function testCanStoreBannerPositionSlide(): void
    {
        // Arrange
        $data = $this->getDefaultBannerPositionSlideData();

        // Act
        $response = $this
            ->actingAsAdmin()
            ->postJson($this->getRoute(), $data)
        ;

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertJsonStructure([
            'result' => [
                'id',
                'title',
                'subtitle',
                'link',
                'color',
                'bg_pattern',
                'starts_at',
                'ends_at',
                'display_time_counter_hours',
                'is_active',
                'banner_position_id',
            ],
        ]);
        $this->assertDatabaseHas((new BannerPositionSlides())->getTable(), [
            'title'              => $data['title'],
            'subtitle'           => $data['subtitle'],
            'banner_position_id' => $data['banner_position_id'],
        ]);
    }

    public function testUnauthorizedUserCannotCreateBannerPositionSlide(): void
    {
        // Arrange
        $data = $this->getDefaultBannerPositionSlideData();

        // Act
        $response = $this->postJson($this->getRoute(), $data);

        // Assert
        $response->assertForbidden();
        $response->assertJsonPath('message', __('auth.not_logged_in'));
    }

    private function getDefaultBannerPositionSlideData(): array
    {
        $mockTime = Carbon::create(2020, 4, 12);
        Carbon::setTestNow($mockTime);

        try {
            return [
                'title'                      => $this->faker->sentence(3),
                'subtitle'                   => $this->faker->sentence(6),
                'link'                       => $this->faker->url(),
                'color'                      => $this->faker->safeHexColor(),
                'bg_pattern'                 => (string) $this->faker->numberBetween(1, 5),
                'starts_at'                  => $mockTime->toISOString(),
                'ends_at'                    => $mockTime->copy()->addDays(5)->toISOString(),
                'display_time_counter_hours' => $this->faker->numberBetween(1, 48),
                'is_active'                  => $this->faker->boolean(),
                'banner_position_id'         => BannerPosition::query()->inRandomOrder()->first()->id,
                'unique_id'                  => create_unique_id(),
            ];
        } finally {
            Carbon::setTestNow(null);
        }
    }

    private function getRoute(array $params = []): string
    {
        return route('marketing.bannerposition.api.admin.v3.banner-position-slides.store', $params);
    }
}
