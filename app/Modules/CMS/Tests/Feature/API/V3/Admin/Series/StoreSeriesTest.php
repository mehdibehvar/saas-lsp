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
 * Test cases for the series creation endpoint in CMS Admin API V3.
 * Tests validation, authorization, and successful creation scenarios.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class StoreSeriesTest extends APITestBase
{
    /**
     * Test successful series creation by an admin user.
     * Verifies both API response and database state.
     *
     * @author Behnam Moradi
     */
    public function testAdminCanSuccessfullyCreateSeries(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $data = $this->getDefaultSeriesData();

        // Act
        $response = $this->postJson($this->getRoute(), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas('cms_series', [
            'title_fa'   => $data['title_fa'],
            'title_en'   => $data['title_en'],
            'slug'       => $data['slug'],
            'created_by' => $this->user->id,
            'type'       => $data['type'],
            'status'     => $data['status'],
        ]);
    }

    /**
     * Test that unauthorized users cannot create series.
     * Verifies that non-admin users cannot access the series creation endpoint.
     *
     * @author Behnam Moradi
     */
    public function testUnauthorizedUserCannotCreateSeries(): void
    {
        // Arrange
        $data = $this->getDefaultSeriesData();

        // Act
        $response = $this->postJson($this->getRoute(), $data);

        // Assert
        $response->assertForbidden();
    }

    /**
     * Test validation for duplicate slug entries.
     * Verifies that series with duplicate slugs are rejected.
     *
     * @author Behnam Moradi
     */
    public function testSeriesCreationFailsWithDuplicateSlug(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Series::factory()->create([
            'slug' => 'test-series',
        ]);
        $data = $this->getDefaultSeriesData();

        // Act
        $response = $this->postJson($this->getRoute(), $data);

        // Assert
        $response->assertStatus(422);
        $response->assertJson([
            'errors' => [
                [
                    'field' => 'slug',
                ],
            ],
        ]);
    }

    /**
     * Test validation for required fields.
     * Verifies that all mandatory fields are properly validated.
     *
     * @author Behnam Moradi
     */
    public function testSeriesCreationRequiresAllMandatoryFields(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Act
        $response = $this->postJson($this->getRoute(), []);

        // Assert
        $response->assertStatus(422);
        $response->assertJson([
            'errors' => [
                [
                    'field' => 'slug',
                ],
                [
                    'field' => 'title_fa',
                ],
                [
                    'field' => 'title_en',
                ],
                [
                    'field' => 'type',
                ],
                [
                    'field' => 'status',
                ],
            ],
        ]);
    }

    /**
     * Get default test data for creating a series.
     *
     * @return array<string, string>
     */
    private function getDefaultSeriesData(): array
    {
        return [
            'title_fa'    => 'سری تست فارسی',
            'title_en'    => 'Test Series EN',
            'slug'        => 'test-series',
            'type'        => 'general',
            'status'      => 'draft',
            'description' => 'Test Description',
        ];
    }

    private function getRoute(): string
    {
        return route('cms.api.admin.v3.series.store');
    }
}
