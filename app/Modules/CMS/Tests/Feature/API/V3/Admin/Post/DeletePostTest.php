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

namespace App\Modules\CMS\Tests\Feature\API\V3\Admin\Post;

use App\Modules\CMS\Entities\Post;
use Tests\APITestBase;

/**
 * Test cases for the post deletion endpoint in CMS Admin API V3.
 * Tests authorization, successful deletion, and error cases.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class DeletePostTest extends APITestBase
{
    /**
     * @var Post The test post instance used across test cases
     *
     * @author Behnam Moradi
     */
    private Post $post;

    /**
     * Set up the test environment.
     * Creates a fresh post instance for each test.
     *
     * @author Behnam Moradi
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->post = Post::factory()->create();
    }

    /**
     * Test that an admin can successfully delete a post.
     * Verifies both API response and database state.
     *
     * @author Behnam Moradi
     */
    public function testAdminCanSuccessfullyDeletePost(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Act
        $response = $this->deleteJson($this->getRoute($this->post->id));

        // Assert
        $response->assertOk()
            ->assertJson([
                'status' => true,
                'result' => [],
            ])
        ;

        $this->assertSoftDeleted('cms_posts', [
            'id' => $this->post->id,
        ]);
    }

    /**
     * Test that unauthorized users cannot delete posts.
     * Expects a forbidden response.
     *
     * @author Behnam Moradi
     */
    public function testUnauthorizedUserCannotDeletePost(): void
    {
        // Act
        $response = $this->deleteJson($this->getRoute($this->post->id));

        // Assert
        $response->assertForbidden();
    }

    /**
     * Test deletion attempt of a non-existent post.
     * Expects a not found response.
     *
     * @author Behnam Moradi
     */
    public function testNonExistentPostCannotBeDeleted(): void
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
     * Test that already deleted posts cannot be deleted again.
     * Expects a not found response.
     *
     * @author Behnam Moradi
     */
    public function testAlreadyDeletedPostCannotBeDeletedAgain(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $this->post->delete();

        // Act
        $response = $this->deleteJson($this->getRoute($this->post->id));

        // Assert
        $response->assertNotFound();
    }

    /**
     * Get the API route for post deletion.
     *
     * @param int $id The ID of the post to delete
     *
     * @return string The fully qualified URL for the delete endpoint
     *
     * @author Behnam Moradi
     */
    private function getRoute(int $id): string
    {
        return route('cms.api.admin.v3.post.delete', [
            'id' => $id,
        ]);
    }
}
