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
    /**
     * Test successful term update by an admin user.
     * Verifies both API response and database state.
     *
     * @author Behnam Moradi
     */
    public function test_admin_can_successfully_update_term(): void
    {
        // Arrange
        $term = Term::factory()->create();
        $data = [
            'name_en' => 'Updated Term',
            'name_fa' => 'ترم به‌روز شده',
            'slug'    => 'updated-term',
            'content' => 'This is an updated term content',
        ];

        // Act
        $this->actingAsAdmin();
        $response = $this->putJson($this->get_route($term), $data);

        // Assert
        $response->assertOk()
            ->assertJson([
                'status'  => true,
                'result'  => [],
                'message' => trans('term::success-messages.updated', [
                    'name' => $data['name_fa'],
                ]),
            ])
        ;
        $this->assertDatabaseHas($term->getTable(), [
            'id'      => $term->id,
            'name_en' => $data['name_en'],
            'name_fa' => $data['name_fa'],
            'slug'    => $data['slug'],
            'content' => $data['content'],
        ]);
    }

    /**
     * Test that guest users cannot update terms.
     *
     * @author Behnam Moradi
     */
    public function test_guest_user_cannot_update_term(): void
    {
        // Arrange
        $term = Term::factory()->create();
        $data = [
            'name_en' => 'Updated Term',
        ];

        // Act
        $response = $this->putJson($this->get_route($term), $data);

        // Assert
        $response->assertForbidden();
        $response->assertJson([
            'status'  => false,
            'message' => trans('auth.not_logged_in'),
        ]);
    }

    /**
     * Data provider for circular reference test cases.
     *
     * @return array<string, array{string, callable(Term, Term, Term): array, int}>
     */
    public static function provide_term_update_fails_on_circular_reference_cases(): iterable
    {
        return [
            'self reference' => [
                'Try to make a term its own parent',
                static fn (Term $root, Term $child, Term $grandchild) => [
                    'parent_id' => $root->id,
                ],
                422,
            ],
            'parent of parent' => [
                'Try to make a term parent of its parent',
                static fn (Term $root, Term $child, Term $grandchild) => [
                    'parent_id' => $child->id,
                ],
                409,
            ],
            'grandparent' => [
                'Try to make a term parent of its grandparent',
                static fn (Term $root, Term $child, Term $grandchild) => [
                    'parent_id' => $grandchild->id,
                ],
                409,
            ],
        ];
    }

    /**
     * Test that term updates fail on circular references.
     *
     * @dataProvider provide_term_update_fails_on_circular_reference_cases
     */
    public function test_term_update_fails_on_circular_reference(
        string $description,
        callable $getUpdateData,
        int $expectedStatus
    ): void {
        // Arrange
        // Create a hierarchy of terms
        $root = Term::factory()->create([
            'type'   => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);
        $child = Term::factory()->create([
            'parent_id' => $root->id,
            'type'      => TermType::Category->value,
            'module'    => TermModule::CMS->value,
        ]);
        $grandchild = Term::factory()->create([
            'parent_id' => $child->id,
            'type'      => TermType::Category->value,
            'module'    => TermModule::CMS->value,
        ]);

        // Act
        $this->actingAsAdmin();
        $response = $this->putJson(
            $this->get_route($root),
            $getUpdateData($root, $child, $grandchild)
        );

        // Assert
        $response->assertStatus($expectedStatus);
    }

    /**
     * Test validation for maximum depth when updating parent.
     *
     * @author Behnam Moradi
     */
    public function test_term_update_fails_when_exceeding_max_depth(): void
    {
        // Arrange

        // Create a hierarchy: root -> child -> grandchild
        $root  = Term::factory()->create();
        $child = Term::factory()->create([
            'parent_id' => $root->id,
            'type'      => $root->type,
            'module'    => $root->module,
        ]);
        $grandchild = Term::factory()->create([
            'parent_id' => $child->id,
            'type'      => $root->type,
            'module'    => $root->module,
        ]);

        // Try to add a new term under grandchild
        $newTerm = Term::factory()->create();
        $data    = [
            'parent_id' => $grandchild->id,
            'type'      => $root->type,
            'module'    => $root->module,
        ];

        // Act
        $this->actingAsAdmin();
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
        Term::factory()->create([
            'slug'   => 'existing-slug',
            'type'   => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);

        $term = Term::factory()->create([
            'type'   => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);
        $data = [
            'slug' => 'existing-slug',
        ];

        // Act
        $this->actingAsAdmin();
        $response = $this->putJson($this->get_route($term), $data);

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
        return route('core.term.api.admin.v3.term.update', [
            'id' => $term->id,
        ]);
    }
}
