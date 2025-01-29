<?php

declare(strict_types=1);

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
        $this->actingAsAdmin();
        $data = $this->get_default_term_data();

        // Act
        $response = $this->postJson($this->get_route(), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas('core_terms', [
            'name_en' => $data['name_en'],
            'name_fa' => $data['name_fa'],
            'slug' => $data['slug'],
            'type' => $data['type'],
        ]);
    }

    /**
     * Test that unauthorized users cannot create terms.
     * Verifies that clients cannot access the term creation endpoint.
     * 
     * @author Behnam Moradi
     */
    public function test_unauthorized_user_cannot_create_term(): void
    {
        // Arrange
        $data = $this->get_default_term_data();

        // Act
        $response = $this->postJson($this->get_route(), $data);

        // Assert
        $response->assertForbidden();
    }

    /**
     * Test validation for duplicate slug entries.
     * Verifies that terms with duplicate slugs are rejected only when type and module match.
     * 
     * @author Behnam Moradi
     */
    public function test_term_creation_fails_with_duplicated_slug(): void
    {
        // Arrange
        $this->actingAsAdmin();
        
        // Create an existing term with specific type and module
        Term::factory()->create([
            'slug' => 'test-term',
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);

        // Case 1: Should fail - Same slug, type, and module
        $data = $this->get_default_term_data([
            'slug' => 'test-term',
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);

        // Act & Assert Case 1
        $response = $this->postJson($this->get_route(), $data);
        $response->assertStatus(422);
        $response->assertJson([
            'errors' => [
                [
                    'field' => 'slug',
                ],
            ],
        ]);

        // Case 2: Should pass - Same slug but different type
        $data['type'] = TermType::Tag->value;
        $response = $this->postJson($this->get_route(), $data);
        $this->assertSuccessAPIResponse($response);

        // Case 3: Should pass - Same slug but different module
        $data = $this->get_default_term_data([
            'slug' => 'test-term',
            'type' => TermType::Category->value,
            'module' => TermModule::LMS->value,
        ]);
        $response = $this->postJson($this->get_route(), $data);
        $this->assertSuccessAPIResponse($response);
    }

    /**
     * Test validation for maximum depth constraint.
     * Verifies that terms cannot exceed the maximum allowed depth of 2 levels.
     * 
     * @author Behnam Moradi
     */
    public function test_term_creation_fails_when_exceeding_max_depth(): void
    {
        // Arrange
        $this->actingAsAdmin();
        
        // Create a root term
        $rootTerm = Term::factory()->create([
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);
        // Create a child term
        $childTerm = Term::factory()->create([
            'parent_id' => $rootTerm->id,
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);
        // Create a grandchild term
        $grandchildTerm = Term::factory()->create([
            'parent_id' => $childTerm->id,
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);
        
        $data = $this->get_default_term_data([
            'parent_id' => $grandchildTerm->id,
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);

        // Act
        $response = $this->postJson($this->get_route(), $data);

        // Assert
        $response->assertStatus(409);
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
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);
        $childTerm = Term::factory()->create([
            'parent_id' => $parentTerm->id,
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);
        $grandchildTerm = Term::factory()->create([
            'parent_id' => $childTerm->id,
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);

        // Try to create a new term with grandchild as parent
        $data = $this->get_default_term_data([
            'parent_id' => $grandchildTerm->id,
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);

        // Act
        $response = $this->postJson($this->get_route(), $data);

        // Assert
        $response->assertStatus(409);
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
     * @param array $overrides Values to override defaults
     */
    private function get_default_term_data(array $overrides = []): array
    {
        return array_merge([
            'name_en' => 'Test Term',
            'name_fa' => 'ترم تست',
            'slug' => 'test-term',
            'type' => TermType::Category->value,
            'content' => 'This is a test term content',
            'is_featured' => false,
            'module' => TermModule::CMS->value,
        ], $overrides);
    }
}
