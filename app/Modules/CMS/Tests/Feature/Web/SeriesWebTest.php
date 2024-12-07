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

namespace App\Modules\CMS\Tests\Feature\Web;

use App\Modules\CMS\Entities\Series;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\WebTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class SeriesWebTest extends WebTestBase
{
    use WithFaker;

    public function testSeriesListShowsExpectedContent(): void
    {
        // Arrange
        $series = $this->seriesProvider();

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute())
        ;

        // Assert
        $response->assertOk();
        $response->assertSee($series->title_fa);
        $response->assertSee($series->title_en);
        $response->assertViewHas('series');
        $response->assertViewHas('types');
        $response->assertViewHas('statuses');
    }

    private function seriesProvider(): Series
    {
        return Series::Factory()
            ->create()
        ;
    }

    private function getRoute(): string
    {
        return route('cms.series.list');
    }
}
