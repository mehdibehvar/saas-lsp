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

namespace App\Modules\CMS\Tests\Feature\API\V3\Admin\Series;

use App\Modules\CMS\Entities\Series;
use Tests\APITestBase;

/**
 * Test cases for the series listing endpoint in CMS Admin API V3.
 * Tests authorization, pagination, and filtering scenarios.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class ListSeriesTest extends APITestBase
{
    /**
     * Test successful series list retrieval by an admin user.
     * Verifies basic list functionality and response structure.
     *
     * @author Behnam Moradi
     */
    public function testAdminCanSuccessfullyRetrieveSeriesList(): self
    {
        // Arrange
        $this->actingAsAdmin();

        Series::factory()->count(3)->create([
            'created_by' => $this->user->id,
        ]);

        // Act
        $response = $this->getJson($this->getRoute());

        // Assert
        $this->assertSuccessAPIResponse($response);

        return $this;
    }

    /**
     * Test pagination functionality of series list.
     * Verifies that pagination parameters are properly handled.
     *
     * @author Behnam Moradi
     */
    public function testSeriesListPaginationWorks(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Series::factory()->count(15)->create([
            'created_by' => $this->user->id,
        ]);

        // Act
        $response = $this->getJson($this->getRoute() . '?page=2&per_page=10');

        // Assert
        $this->assertSuccessAPIResponse($response);
        self::assertSame(2, $response->json('meta.pagination.current_page'));
        self::assertCount(5, $response->json('result'));
    }

    /**
     * Test that unauthorized users cannot access series list.
     * Verifies proper access control for the listing endpoint.
     *
     * @author Behnam Moradi
     */
    public function testUnauthorizedUserCannotAccessSeriesList(): void
    {
        // Act
        $response = $this->getJson($this->getRoute());

        // Assert
        $response->assertForbidden();
    }

    /**
     * Test series list filtering by title.
     * Verifies that search functionality works correctly.
     *
     * @author Behnam Moradi
     */
    public function testSeriesListCanBeFilteredByTitle(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Series::factory()->create([
            'title_en'   => 'Target Series',
            'created_by' => $this->user->id,
        ]);
        Series::factory()->create([
            'title_en'   => 'Other Series',
            'created_by' => $this->user->id,
        ]);

        // Act
        $response = $this->getJson($this->getRoute() . '?search=title_en:Target&searchFields=title_en');

        // Assert
        $this->assertSuccessAPIResponse($response);
        self::assertSame('Target Series', $response->json('result.0.title_en'));
        self::assertCount(1, $response->json('result'));
    }

    /**
     * Get the route for the list endpoint.
     */
    private function getRoute(): string
    {
        return route('cms.api.admin.v3.series.index');
    }
}
