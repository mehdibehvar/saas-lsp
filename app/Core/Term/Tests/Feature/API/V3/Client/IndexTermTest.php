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

namespace App\Core\Term\Tests\Feature\API\V3\Client;

use App\Core\Term\Entities\Term;
use Tests\APITestBase;

/**
 * Test cases for the term listing endpoint in Client API V3.
 * Tests listing, pagination and search functionality for terms.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class IndexTermTest extends APITestBase
{
    /**
     * Test successful listing of terms through the API.
     * Verifies that the endpoint returns a successful response with terms.
     *
     * @author Behnam Moradi
     */
    public function testCanListTerms(): void
    {
        // Arrange
        Term::factory()->count(3)->create();

        // Act
        $response = $this->actingAsGuess()->getJson($this->get_route());

        // Assert
        $this->assertSuccessAPIResponse($response);

        $response->assertJsonStructure([
            'result' => [
                '*' => [
                    'id',
                    'type',
                    'slug',
                    'name_en',
                    'name_fa',
                ],
            ],
        ]);
    }

    /**
     * Test pagination functionality of terms listing.
     * Verifies that the endpoint correctly handles page and per_page parameters.
     *
     * @author Behnam Moradi
     */
    public function testCanPaginateTerms(): void
    {
        // Arrange
        Term::factory()->count(15)->create();

        // Act
        $response = $this->actingAsGuess()->getJson($this->get_route() . '?page=2&per_page=10');

        // Assert
        $this->assertSuccessAPIResponse($response);
        self::assertCount(5, $response->json('result'));
        self::assertSame(15, $response->json('meta.pagination.total'));
        self::assertSame(2, $response->json('meta.pagination.current_page'));
    }

    /**
     * Test search functionality for terms.
     * Verifies that the endpoint can filter terms based on search parameter.
     *
     * @author Behnam Moradi
     */
    public function testCanSearchTerms(): void
    {
        // Arrange
        Term::factory()->create([
            'name_en' => 'Special Term',
        ]);
        Term::factory()->create([
            'name_en' => 'Another Term',
        ]);

        // Act
        $response = $this->actingAsGuess()->getJson($this->get_route() . '?search=name_en:Special&searchFields=name_en');

        // Assert
        $this->assertSuccessAPIResponse($response);
        self::assertCount(1, $response->json('result'));
        self::assertSame('Special Term', $response->json('result.0.name_en'));
    }

    /**
     * Get the API route for term listing.
     *
     * @return string The API route
     */
    private function get_route(): string
    {
        return route('core.term.api.client.v3.term.index');
    }
}