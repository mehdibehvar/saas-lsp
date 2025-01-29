<?php

declare(strict_types=1);

namespace App\Core\Term\Tests\Feature\API\V3\Admin;

use App\Core\Term\Entities\Term;
use Tests\APITestBase;

/**
 * Test cases for the term update endpoint in Admin API V3.
 * Tests validation, authorization, and successful update scenarios.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class UpdateTermTest extends APITestBase
{
    private Term $term;

    protected function setUp(): void
    {
        parent::setUp();
        $this->term = Term::factory()->create();
    }

    /**
     * Test successful term update by an admin user.
     * Verifies both API response and database state.
     * 
     * @author Behnam Moradi
     */
    public function test_admin_can_successfully_update_term(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $data = [
            'name_en' => 'Updated Term',
            'name_fa' => 'ترم به‌روز شده',
            'slug' => 'updated-term',
            'content' => 'This is an updated term content',
        ];

        // Act
        $response = $this->putJson($this->get_route($this->term), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas('core_terms', [
            'id' => $this->term->id,
            'name_en' => $data['name_en'],
            'name_fa' => $data['name_fa'],
            'slug' => $data['slug'],
            'content' => $data['content'],
        ]);
    }

    /**
     * Test that unauthorized users cannot update terms.
     * 
     * @author Behnam Moradi
     */
    public function test_unauthorized_user_cannot_update_term(): void
    {
        // Arrange
        $data = [
            'name_en' => 'Updated Term',
        ];

        // Act
        $response = $this->putJson($this->get_route($this->term), $data);

        // Assert
        $response->assertForbidden();
    }

    /**
     * Test validation for circular reference prevention.
     * Verifies that a term cannot be its own parent or child.
     * 
     * @author Behnam Moradi
     */
    public function test_term_update_fails_on_circular_reference(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Create a hierarchy: root -> child -> grandchild
        $childTerm = Term::factory()->create([
            'parent_id' => $this->term->id,
            'type' => $this->term->type,
            'module' => $this->term->module,
        ]);
        $grandchildTerm = Term::factory()->create([
            'parent_id' => $childTerm->id,
            'type' => $this->term->type,
            'module' => $this->term->module,
        ]);

        // Case 1: Try to make a term its own parent
        $response = $this->putJson($this->get_route($this->term), [
            'parent_id' => $this->term->id,
        ]);

        $response->assertStatus(422);

        // Case 2: Try to make a term parent of its parent
        $response = $this->putJson($this->get_route($childTerm), [
            'parent_id' => $grandchildTerm->id,
        ]);

        $response->assertStatus(409);

        // Case 3: Try to make root term child of its grandchild
        $response = $this->putJson($this->get_route($this->term), [
            'parent_id' => $grandchildTerm->id,
        ]);

        $response->assertStatus(409);
    }

    /**
     * Test validation for maximum depth when updating parent.
     * 
     * @author Behnam Moradi
     */
    public function test_term_update_fails_when_exceeding_max_depth(): void
    {
        // Arrange
        $this->actingAsAdmin();
        
        // Create a hierarchy: root -> child -> grandchild
        $childTerm = Term::factory()->create([
            'parent_id' => $this->term->id,
            'type' => $this->term->type,
            'module' => $this->term->module,
        ]);
        $grandchildTerm = Term::factory()->create([
            'parent_id' => $childTerm->id,
            'type' => $this->term->type,
            'module' => $this->term->module,
        ]);
        
        // Try to add a new term under grandchild
        $newTerm = Term::factory()->create();
        $data = [
            'parent_id' => $grandchildTerm->id,
            'type' => $this->term->type,
            'module' => $this->term->module,
        ];

        // Act
        $response = $this->putJson($this->get_route($newTerm), $data);

        // Assert
        $response->assertStatus(409);
    }

    /**
     * Test validation for duplicate slug when updating.
     * 
     * @author Behnam Moradi
     */
    public function test_term_update_fails_with_duplicated_slug(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Term::factory()->create([
            'slug' => 'existing-slug',
            'type' => $this->term->type,
            'module' => $this->term->module,
        ]);
        
        $data = [
            'slug' => 'existing-slug',
        ];

        // Act
        $response = $this->putJson($this->get_route($this->term), $data);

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
     * Get the API route for term update.
     */
    private function get_route(Term $term): string
    {
        return route('core.term.api.admin.v3.term.update', ['id' => $term->id]);
    }
}
