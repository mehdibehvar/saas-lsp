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
    /**
     * Test successful term deletion by an admin user.
     *
     * @author Behnam Moradi
     */
    public function test_admin_can_successfully_delete_term(): void
    {
        // Arrange
        $term = Term::factory()->create();

        // Act
        $this->actingAsAdmin();
        $response = $this->deleteJson($this->get_route($term));

        // Assert
        $response->assertOk()
            ->assertJson([
                'status'  => true,
                'result'  => [],
                'message' => trans('term::success-messages.deleted', [
                    'name' => $term->name_fa,
                ]),
            ])
        ;
        $this->assertSoftDeleted($term->getTable(), [
            'id' => $term->id,
        ]);
    }

    /**
     * Test that guest users cannot delete terms.
     *
     * @author Behnam Moradi
     */
    public function test_guest_user_cannot_delete_term(): void
    {
        // Arrange
        $term = Term::factory()->create();

        // Act
        $response = $this->deleteJson($this->get_route($term));

        // Assert
        $response->assertForbidden();
        $response->assertJson([
            'status'  => false,
            'message' => trans('auth.not_logged_in'),
        ]);
    }

    /**
     * Test deleting a term with children (cascade delete).
     *
     * @author Behnam Moradi
     */
    public function test_deleting_term_with_children_cascade(): void
    {
        // Arrange
        $term = Term::factory()->create();

        // Create child terms
        $childTerm1 = Term::factory()->create([
            'parent_id' => $term->id,
        ]);
        $childTerm2 = Term::factory()->create([
            'parent_id' => $term->id,
            'type'      => $term->type,
            'module'    => $term->module,
        ]);
        $grandchildTerm = Term::factory()->create([
            'parent_id' => $childTerm1->id,
            'type'      => $term->type,
            'module'    => $term->module,
        ]);

        // Act
        $this->actingAsAdmin();
        $response = $this->deleteJson($this->get_route($term), [
            'deleteChildren' => true,
        ]);

        // Assert
        $response->assertOk()
            ->assertJson([
                'status'  => true,
                'result'  => [],
                'message' => trans('term::success-messages.deleted', [
                    'name' => $term->name_fa,
                ]),
            ])
        ;

        $this->assertSoftDeleted($term->getTable(), [
            'id' => $term->id,
        ]);
        $this->assertSoftDeleted($term->getTable(), [
            'id' => $childTerm1->id,
        ]);
        $this->assertSoftDeleted($term->getTable(), [
            'id' => $childTerm2->id,
        ]);
        $this->assertSoftDeleted($term->getTable(), [
            'id' => $grandchildTerm->id,
        ]);
    }

    /**
     * Test deleting a term without deleting children (orphan children).
     *
     * @author Behnam Moradi
     */
    public function test_deleting_term_without_deleting_children(): void
    {
        // Arrange
        $term = Term::factory()->create();

        // Create child terms
        $childTerm1 = Term::factory()->create([
            'parent_id' => $term->id,
        ]);
        $childTerm2 = Term::factory()->create([
            'parent_id' => $term->id,
        ]);

        // Act
        $this->actingAsAdmin();
        $response = $this->deleteJson($this->get_route($term), [
            'delete_children' => false,
        ]);

        // Assert
        $response->assertOk()
            ->assertJson([
                'status'  => true,
                'result'  => [],
                'message' => trans('term::success-messages.deleted', [
                    'name' => $term->name_fa,
                ]),
            ])
        ;
        $this->assertSoftDeleted($term->getTable(), [
            'id' => $term->id,
        ]);
        $this->assertDatabaseHas($term->getTable(), [
            'id'         => $childTerm1->id,
            'parent_id'  => null,
            'deleted_at' => null,
        ]);
        $this->assertDatabaseHas($term->getTable(), [
            'id'         => $childTerm2->id,
            'parent_id'  => null,
            'deleted_at' => null,
        ]);
    }

    /**
     * Get the API route for term deletion.
     */
    private function get_route(Term $term): string
    {
        return route('core.term.api.admin.v3.term.delete', [
            'id' => $term->id,
        ]);
    }
}
