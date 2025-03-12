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

namespace App\Core\Term\Tests\Feature\API\V3\Admin;

use App\Core\Term\Entities\Term;
use Tests\APITestBase;

/**
 * Test cases for the term listing endpoint in Admin API V3.
 * Tests authorization and successful listing scenarios.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class ListTermTest extends APITestBase
{
    /**
     * Test successful term listing by an admin user.
     *
     * @author Behnam Moradi
     */
    public function test_admin_can_successfully_list_terms(): void
    {
        // Arrange
        Term::factory()->count(3)->create();

        // Act
        $this->actingAsAdmin();
        $response = $this->getJson($this->get_route());

        // Assert
        $this->assertSuccessAPIResponse($response);

        self::assertCount(3, $response->json('result'));
        self::assertSame(3, $response->json('meta.pagination.total'));
        // check each term has id
        collect($response->json('result'))->each(static function ($term): void {
            self::assertArrayHasKey('id', $term);
        });
    }

    /**
     * Test that guest users cannot list terms.
     *
     * @author Behnam Moradi
     */
    public function test_guest_user_cannot_list_terms(): void
    {
        // Arrange
        Term::factory()->count(3)->create();

        // Act
        $response = $this->getJson($this->get_route());

        // Assert
        $response->assertForbidden();
        $response->assertJson([
            'status'  => false,
            'message' => trans('auth.not_logged_in'),
        ]);
    }

    /**
     * Test listing terms with pagination.
     *
     * @author Behnam Moradi
     */
    public function test_term_listing_with_pagination(): void
    {
        // Arrange
        Term::factory()->count(15)->create();

        // Act
        $this->actingAsAdmin();
        $response = $this->getJson($this->get_route() . '?page=2&per_page=10');

        // Assert
        $this->assertSuccessAPIResponse($response);

        self::assertCount(5, $response->json('result'));
        self::assertSame(2, $response->json('meta.pagination.current_page'));
        self::assertSame(10, $response->json('meta.pagination.per_page'));
        self::assertSame(15, $response->json('meta.pagination.total'));
    }

    /**
     * Test listing terms with search filter.
     *
     * @author Behnam Moradi
     */
    public function test_term_listing_with_search(): void
    {
        // Arrange
        Term::factory()->create([
            'name_en' => 'PHP Programming',
            'name_fa' => 'برنامه‌نویسی پی‌اچ‌پی',
        ]);
        Term::factory()->create([
            'name_en' => 'JavaScript Basics',
            'name_fa' => 'مبانی جاوااسکریپت',
        ]);
        Term::factory()->create([
            'name_en' => 'PHP Advanced',
            'name_fa' => 'پی‌اچ‌پی پیشرفته',
        ]);

        // Act
        $this->actingAsAdmin();
        $response = $this->getJson($this->get_route() . '?search=name_en:php&searchFields=name_en');

        // Assert
        $this->assertSuccessAPIResponse($response);

        self::assertCount(2, $response->json('result'));
        $response->assertJsonFragment([
            'name_en' => 'PHP Programming',
        ]);
        $response->assertJsonFragment([
            'name_en' => 'PHP Advanced',
        ]);
    }

    /**
     * Get the API route for term listing.
     */
    private function get_route(): string
    {
        return route('core.term.api.admin.v3.term.index');
    }
}
