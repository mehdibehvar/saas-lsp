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
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use Tests\APITestBase;

/**
 * Test cases for the series update endpoint in CMS Admin API V3.
 * Tests validation, authorization, and successful update scenarios.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class UpdateSeriesTest extends APITestBase
{
    private Series $series;

    /**
     * Set up the test environment.
     * Creates a test series for each test case.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->series = Series::factory()->create();
    }

    /**
     * Test successful series update by an admin user.
     * Verifies both API response and database state.
     *
     * @author Behnam Moradi
     */
    public function testAdminCanSuccessfullyUpdateSeries(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $data = $this->getUpdateSeriesData();

        // Act
        $response = $this->putJson($this->getRoute($this->series->id), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas('cms_series', [
            'id'       => $this->series->id,
            'title_fa' => $data['title_fa'],
            'title_en' => $data['title_en'],
            'slug'     => $data['slug'],
            'status'   => $data['status'],
            'type'     => $data['type'],
        ]);
    }

    /**
     * Test that unauthorized users cannot update series.
     * Verifies that non-admin users cannot access the series update endpoint.
     *
     * @author Behnam Moradi
     */
    public function testUnauthorizedUserCannotUpdateSeries(): void
    {
        // Arrange
        $data = $this->getUpdateSeriesData();

        // Act
        $response = $this->putJson($this->getRoute($this->series->id), $data);

        // Assert
        $response->assertForbidden();
    }

    /**
     * Test validation for duplicate slug entries.
     * Verifies that series updates with duplicate slugs are rejected.
     *
     * @author Behnam Moradi
     */
    public function testSeriesUpdateFailsWithDuplicateSlug(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Series::factory()->create([
            'slug' => 'existing-slug',
        ]);
        $data = $this->getUpdateSeriesData([
            'slug' => 'existing-slug',
        ]);

        // Act
        $response = $this->putJson($this->getRoute($this->series->id), $data);

        // Assert
        $response->assertStatus(422);
    }

    /**
     * Test that non-existent series cannot be updated.
     * Verifies proper handling of requests for non-existent series.
     *
     * @author Behnam Moradi
     */
    public function testNonExistentSeriesCannotBeUpdated(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $nonExistentId = 0;
        $data          = $this->getUpdateSeriesData();

        // Act
        $response = $this->putJson($this->getRoute($nonExistentId), $data);

        // Assert
        $response->assertNotFound();
    }

    /**
     * Get default test data for updating a series.
     *
     * @param array<string, string> $overrides Override default values
     *
     * @return array<string, string>
     */
    private function getUpdateSeriesData(array $overrides = []): array
    {
        $defaults = [
            'title_fa'    => 'سری به‌روز شده',
            'title_en'    => 'Updated Series EN',
            'slug'        => 'updated-series',
            'type'        => SeriesType::General->value,
            'status'      => SeriesStatus::Completed->value,
            'description' => 'Updated Description',
        ];

        return array_merge($defaults, $overrides);
    }

    private function getRoute(int $id): string
    {
        return route('cms.api.admin.v3.series.update', [
            'id' => $id,
        ]);
    }
}
