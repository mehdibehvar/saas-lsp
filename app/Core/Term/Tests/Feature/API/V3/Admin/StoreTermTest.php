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
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use Tests\APITestBase;

/**
 * Test cases for the term creation endpoint in Admin API V3.
 * Tests validation, authorization, and successful creation scenarios.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class StoreTermTest extends APITestBase
{
    /**
     * Test successful term creation by an admin user.
     * Verifies both API response and database state.
     *
     * @author Behnam Moradi
     */
    public function test_admin_can_successfully_create_term(): void
    {
        // Arrange
        $data = $this->get_default_term_data();

        // Act
        $this->actingAsAdmin();
        $response = $this->postJson($this->get_route(), $data);

        // Assert
        $response->assertOk()
            ->assertJson([
                'status'  => true,
                'result'  => [],
                'message' => trans('term::success-messages.created', [
                    'name' => $data['name_fa'],
                ]),
            ])
        ;
        $this->assertDatabaseHas('core_terms', [
            'name_en' => $data['name_en'],
            'name_fa' => $data['name_fa'],
            'slug'    => $data['slug'],
            'type'    => $data['type'],
        ]);
    }

    /**
     * Test that guest users cannot create terms.
     * Verifies that clients cannot access the term creation endpoint.
     *
     * @author Behnam Moradi
     */
    public function test_guest_user_cannot_create_term(): void
    {
        // Arrange
        $data = $this->get_default_term_data();

        // Act
        $response = $this->postJson($this->get_route(), $data);

        // Assert
        $response->assertForbidden();
        $response->assertJson([
            'status'  => false,
            'message' => trans('auth.not_logged_in'),
        ]);
    }

    /**
     * Test validation for duplicate slug entries.
     * Verifies that terms with duplicate slugs are rejected when type and module match.
     *
     * @author Behnam Moradi
     */
    public function test_term_creation_fails_with_duplicated_slug(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Create first term
        $data = $this->get_default_term_data([
            'slug'   => 'test-term',
            'type'   => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);
        $this->postJson($this->get_route(), $data);

        // Act - Try to create second term with same slug, type and module
        $response = $this->postJson($this->get_route(), $data);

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
    public function test_term_creation_requires_all_mandatory_fields(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Act
        $response = $this->postJson($this->get_route(), []);

        // Assert
        $response->assertStatus(422);
        $response->assertJson([
            'errors' => [
                [
                    'field' => 'type',
                ],
                [
                    'field' => 'name_en',
                ],
                [
                    'field' => 'name_fa',
                ],
                [
                    'field' => 'module',
                ],
                [
                    'field' => 'slug',
                ],
            ],
        ]);
    }

    /**
     * Test validation for circular reference prevention.
     * Verifies that a term cannot be its own parent or child.
     *
     * @author Behnam Moradi
     */
    public function test_term_creation_fails_with_circular_reference(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Create a term with children and grandchildren
        $parentTerm = Term::factory()->create([
            'type'   => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);
        $childTerm = Term::factory()->create([
            'parent_id' => $parentTerm->id,
            'type'      => TermType::Category->value,
            'module'    => TermModule::CMS->value,
        ]);
        $grandchildTerm = Term::factory()->create([
            'parent_id' => $childTerm->id,
            'type'      => TermType::Category->value,
            'module'    => TermModule::CMS->value,
        ]);

        // Try to create a new term with grandchild as parent
        $data = $this->get_default_term_data([
            'parent_id' => $grandchildTerm->id,
            'type'      => TermType::Category->value,
            'module'    => TermModule::CMS->value,
        ]);

        // Act
        $response = $this->postJson($this->get_route(), $data);

        // Assert
        $response->assertStatus(409);
    }

    /**
     * Test that term creation succeeds with same slug but different type.
     * Verifies that terms with same slug can be created when they have different types.
     *
     * @author Behnam Moradi
     */
    public function test_term_creation_succeeds_with_same_slug_different_type(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Create first term
        $data = $this->get_default_term_data([
            'slug' => 'test-term',
            'type' => TermType::Category->value,
        ]);
        $this->postJson($this->get_route(), $data);

        // Act - Create second term with same slug but different type
        $data['type'] = TermType::Tag->value;
        $response     = $this->postJson($this->get_route(), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas('core_terms', [
            'slug' => 'test-term',
            'type' => TermType::Tag->value,
        ]);
    }

    /**
     * Test that term creation succeeds with same slug but different module.
     * Verifies that terms with same slug can be created when they belong to different modules.
     *
     * @author Behnam Moradi
     */
    public function test_term_creation_succeeds_with_same_slug_different_module(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Create first term
        $data = $this->get_default_term_data([
            'slug'   => 'test-term',
            'type'   => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);
        $this->postJson($this->get_route(), $data);

        // Act - Create second term with same slug but different module
        $data['module'] = TermModule::LMS->value;
        $response       = $this->postJson($this->get_route(), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas('core_terms', [
            'slug'   => 'test-term',
            'type'   => TermType::Category->value,
            'module' => TermModule::LMS->value,
        ]);
    }

    /**
     * Get the API route for term creation.
     */
    private function get_route(): string
    {
        return route('core.term.api.admin.v3.term.store');
    }

    /**
     * Get default term data for testing.
     *
     * @param array<string, mixed> $overrides Values to override defaults
     *
     * @return array<string, mixed>
     */
    private function get_default_term_data(array $overrides = []): array
    {
        return array_merge([
            'name_en' => 'Test Term',
            'name_fa' => 'ترم تست',
            'slug'    => 'test-term',
            'type'    => TermType::Category->value,
            'module'  => TermModule::CMS->value,
            'content' => 'This is a test term',
        ], $overrides);
    }
}
