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
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use Tests\APITestBase;

/**
 * Test case for post update functionality in the CMS module.
 *
 * This test class verifies the update functionality of posts in the CMS system.
 * It covers various scenarios including successful updates, authorization checks,
 * validation rules, and error cases.
 *
 * @internal
 *
 * @coversNothing
 */
final class UpdatePostTest extends APITestBase
{
    private Post $post;

    /**
     * Set up the test environment.
     *
     * Creates a test post using the factory before each test.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->post = Post::factory()->create();
    }

    /**
     * Test successful post update by admin.
     *
     * Verifies that an admin can successfully update all fields of a post
     * and the changes are properly reflected in the database.
     */
    public function testAdminCanSuccessfullyUpdatePost(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $data = $this->getDefaultUpdateData();
        $originalId = $this->post->id;

        // Act
        $response = $this->putJson($this->getRoute($this->post->id), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);

        // Check that the ID hasn't changed
        $updatedPost = Post::find($originalId);
        $this->assertNotNull($updatedPost, 'Post should still exist with the same ID');
        $this->assertEquals($originalId, $updatedPost->id, 'Post ID should not change after update');

        $this->assertDatabaseHas('cms_posts', [
            'id'         => $originalId,
            'title'      => $data['title'],
            'slug'       => $data['slug'],
            'content'    => $data['content'],
            'creator_id' => $this->user->id,
            'status'     => $data['status'],
        ]);
    }

    /**
     * Test unauthorized access prevention.
     *
     * Ensures that non-admin users cannot update posts.
     */
    public function testUnauthorizedUserCannotUpdatePost(): void
    {
        // Arrange
        $this->actingAsClient();
        $data = $this->getDefaultUpdateData();

        // Act
        $response = $this->putJson($this->getRoute($this->post->id), $data);

        // Assert
        $response->assertForbidden();
    }

    /**
     * Test duplicate slug validation.
     *
     * Verifies that a post cannot be updated with a slug that already exists
     * in another post.
     */
    public function testPostUpdateFailsWithDuplicatedSlug(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Post::factory()->create([
            'slug' => 'existing-slug',
        ]);
        $data = $this->getDefaultUpdateData([
            'slug' => 'existing-slug',
        ]);

        // Act
        $response = $this->putJson($this->getRoute($this->post->id), $data);

        // Assert
        $response->assertStatus(422);
    }

    /**
     * Test update attempt on non-existent post.
     *
     * Ensures proper error response when attempting to update a post that doesn't exist.
     */
    public function testNonExistentPostCannotBeUpdated(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $nonExistentId = 0;
        $data          = $this->getDefaultUpdateData();

        // Act
        $response = $this->putJson($this->getRoute($nonExistentId), $data);

        // Assert
        $response->assertNotFound();
    }

    /**
     * Test validation of required fields.
     *
     * Verifies that all mandatory fields are properly validated during update.
     */
    public function testPostUpdateRequiresAllMandatoryFields(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Act
        $response = $this->putJson($this->getRoute($this->post->id), []);

        // Assert
        $response->assertStatus(422);
        $response->assertJson([
            'errors' => [
                [
                    'field' => 'slug',
                ],
                [
                    'field' => 'wp_slug',
                ],
                [
                    'field' => 'content',
                ],
                [
                    'field' => 'type',
                ],
                [
                    'field' => 'creator_id',
                ],
                [
                    'field' => 'author_id',
                ],
                [
                    'field' => 'title',
                ],
                [
                    'field' => 'status',
                ],
            ],
        ]);
    }

    /**
     * Get default data for post updates.
     *
     * Provides a base set of data for updating posts, with the option to override specific fields.
     *
     * @param array $overrides Fields to override in the default data
     *
     * @return array Complete data set for post update
     */
    private function getDefaultUpdateData(array $overrides = []): array
    {
        return array_merge([
            'title'      => 'Updated Test Post',
            'slug'       => 'updated-test-post',
            'type'       => PostType::Post,
            'content'    => 'Updated test content for the post',
            'excerpt'    => 'Updated test excerpt',
            'wp_slug'    => 'updated-test-post',
            'creator_id' => $this->user->id,
            'author_id'  => $this->user->id,
            'status'     => PostStatus::Published,
        ], $overrides);
    }

    /**
     * Get the route for updating a post.
     *
     * @param int $id Post ID
     *
     * @return string Full route for the update endpoint
     */
    private function getRoute(int $id): string
    {
        return route('cms.api.admin.v3.post.update', [
            'id' => $id,
        ]);
    }
}
