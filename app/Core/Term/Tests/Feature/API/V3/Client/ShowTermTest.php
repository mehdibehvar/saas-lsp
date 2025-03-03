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
 * Test cases for showing individual terms in Client API V3.
 * Tests retrieving single term details by ID.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class ShowTermTest extends APITestBase
{
    /**
     * Test retrieving a single term by ID.
     * Verifies that the endpoint returns the correct term data structure.
     *
     * @author Behnam Moradi
     */
    public function testCanShowTermById(): void
    {
        // Arrange
        $term = Term::factory()->create();

        // Act
        $response = $this->actingAsGuess()->getJson($this->get_route($term->id));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertJsonStructure([
            'result' => [
                'id',
                'type',
                'slug',
                'name_en',
                'name_fa',
            ],
        ]);
    }

    /**
     * Get the API route for showing a single term.
     *
     * @param int $id The term ID
     *
     * @return string The API route
     */
    private function get_route(int $id): string
    {
        return route('core.term.api.client.v3.term.show', [
            'id' => $id,
        ]);
    }
}
