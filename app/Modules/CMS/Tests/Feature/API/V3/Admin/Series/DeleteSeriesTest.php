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
 * Test cases for the series deletion endpoint in CMS Admin API V3.
 * Tests validation, authorization, and successful deletion scenarios.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class DeleteSeriesTest extends APITestBase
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
     * Test successful series deletion by an admin user.
     * Verifies both API response and database state.
     *
     * @author Behnam Moradi
     */
    public function testAdminCanSuccessfullyDeleteSeries(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Act
        $response = $this->deleteJson($this->getRoute($this->series->id));

        // Assert
        $response->assertOk()
            ->assertJson([
                'status' => true,
                'result' => [],
            ])
        ;

        $this->assertSoftDeleted('cms_series', [
            'id' => $this->series->id,
        ]);
    }

    /**
     * Test that unauthorized users cannot delete series.
     * Verifies that non-admin users cannot access the series deletion endpoint.
     *
     * @author Behnam Moradi
     */
    public function testUnauthorizedUserCannotDeleteSeries(): void
    {
        // Act
        $response = $this->deleteJson($this->getRoute($this->series->id));

        // Assert
        $response->assertForbidden();
    }

    /**
     * Test that non-existent series cannot be deleted.
     * Verifies proper handling of requests for non-existent series.
     *
     * @author Behnam Moradi
     */
    public function testNonExistentSeriesCannotBeDeleted(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $nonExistentId = 0;

        // Act
        $response = $this->deleteJson($this->getRoute($nonExistentId));

        // Assert
        $response->assertNotFound();
    }

    /**
     * Test that already deleted series cannot be deleted again.
     * Verifies proper handling of requests for already deleted series.
     *
     * @author Behnam Moradi
     */
    public function testAlreadyDeletedSeriesCannotBeDeletedAgain(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $this->series->delete();

        // Act
        $response = $this->deleteJson($this->getRoute($this->series->id));

        // Assert
        $response->assertNotFound();
    }

    /**
     * Get the route for the delete endpoint.
     *
     * @param int $id Series ID
     */
    private function getRoute(int $id): string
    {
        return route('cms.api.admin.v3.series.delete', [
            'id' => $id,
        ]);
    }
}
