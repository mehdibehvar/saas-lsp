<?php

declare(strict_types=1);

namespace App\Core\Term\Tests\Feature\API\V3\Admin;

use App\Core\Term\Entities\Term;
use Tests\APITestBase;

/**
 * Test cases for the term deletion endpoint in Admin API V3.
 * Tests validation, authorization, and successful deletion scenarios.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class DeleteTermTest extends APITestBase
{
    private Term $term;

    protected function setUp(): void
    {
        parent::setUp();
        $this->term = Term::factory()->create();
    }

    /**
     * Test successful term deletion by an admin user.
     * 
     * @author Behnam Moradi
     */
    public function test_admin_can_successfully_delete_term(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Act
        $response = $this->deleteJson($this->get_route($this->term));

        // Assert
        $response->assertOk()
        ->assertJson([
            'status' => true,
            'result' => [],
        ]);
        $this->assertSoftDeleted('core_terms', [
            'id' => $this->term->id,
        ]);
    }

    /**
     * Test that unauthorized users cannot delete terms.
     * 
     * @author Behnam Moradi
     */
    public function test_unauthorized_user_cannot_delete_term(): void
    {
        // Act
        $response = $this->deleteJson($this->get_route($this->term));

        // Assert
        $response->assertForbidden();
    }

    /**
     * Test deleting a term with children (cascade delete).
     * 
     * @author Behnam Moradi
     */
    public function test_deleting_term_with_children_cascade(): void
    {
        // Arrange
        $this->actingAsAdmin();
        
        // Create child terms
        $childTerm1 = Term::factory()->create(['parent_id' => $this->term->id]);
        $childTerm2 = Term::factory()->create([
            'parent_id' => $this->term->id,
            'type' => $this->term->type,
            'module' => $this->term->module,
        ]);
        $grandchildTerm = Term::factory()->create([
            'parent_id' => $childTerm1->id,
            'type' => $this->term->type,
            'module' => $this->term->module,
        ]);

        // Act
        $response = $this->deleteJson($this->get_route($this->term), [
            'deleteChildren' => true,
        ]);

        // Assert
        $response->assertOk()
        ->assertJson([
            'status' => true,
            'result' => [],
        ]);

        $this->assertSoftDeleted('core_terms', ['id' => $this->term->id]);
        $this->assertSoftDeleted('core_terms', ['id' => $childTerm1->id]);
        $this->assertSoftDeleted('core_terms', ['id' => $childTerm2->id]);
        $this->assertSoftDeleted('core_terms', ['id' => $grandchildTerm->id]);
    }

    /**
     * Test deleting a term without deleting children (orphan children).
     * 
     * @author Behnam Moradi
     */
    public function test_deleting_term_without_deleting_children(): void
    {
        // Arrange
        $this->actingAsAdmin();
        
        // Create child terms
        $childTerm1 = Term::factory()->create(['parent_id' => $this->term->id]);
        $childTerm2 = Term::factory()->create(['parent_id' => $this->term->id]);

        // Act
        $response = $this->deleteJson($this->get_route($this->term), [
            'delete_children' => false,
        ]);

        // Assert
        $response->assertOk()
        ->assertJson([
            'status' => true,
            'result' => [],
        ]);
        $this->assertSoftDeleted('core_terms', ['id' => $this->term->id]);
        $this->assertDatabaseHas('core_terms', [
            'id' => $childTerm1->id,
            'parent_id' => null,
            'deleted_at' => null,
        ]);
        $this->assertDatabaseHas('core_terms', [
            'id' => $childTerm2->id,
            'parent_id' => null,
            'deleted_at' => null,
        ]);
    }

    /**
     * Get the API route for term deletion.
     */
    private function get_route(Term $term): string
    {
        return route('core.term.api.admin.v3.term.delete', ['id' => $term->id]);
    }
}
