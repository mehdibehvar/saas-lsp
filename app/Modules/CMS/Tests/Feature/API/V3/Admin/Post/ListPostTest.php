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
 * Test cases for the post listing endpoint in CMS Admin API V3.
 * Tests authorization, pagination, and filtering capabilities.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class ListPostTest extends APITestBase
{
    /**
     * Test that an admin can successfully retrieve a list of posts.
     * Creates sample posts and verifies the response structure.
     *
     * @author Behnam Moradi
     */
    public function testAdminCanSuccessfullyRetrievePostList(): void
    {
        // Arrange
        $this->actingAsAdmin();

        Post::factory()->count(3)->create();

        // Act
        $response = $this->getJson($this->getRoute());

        // Assert
        $this->assertSuccessAPIResponse($response);

        self::assertCount(3, $response->json('result'));
        self::assertSame(3, $response->json('meta.pagination.total'));
    }

    /**
     * Test that pagination works correctly for the post list.
     * Creates 15 posts and verifies page 2 with 10 items per page.
     *
     * @author Behnam Moradi
     */
    public function testPostListPaginationWorks(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Post::factory()->count(15)->create();

        // Act
        $response = $this->getJson($this->getRoute() . '?page=2&per_page=10');

        // Assert
        $this->assertSuccessAPIResponse($response);
        self::assertSame(2, $response->json('meta.pagination.current_page'));
        self::assertSame(10, $response->json('meta.pagination.per_page'));
        self::assertSame(15, $response->json('meta.pagination.total'));
    }

    /**
     * Test that unauthorized users cannot access the post list.
     * Expects a forbidden response.
     *
     * @author Behnam Moradi
     */
    public function testUnauthorizedUserCannotAccessPostList(): void
    {
        // Act
        $response = $this->getJson($this->getRoute());

        // Assert
        $response->assertForbidden();
    }

    /**
     * Test that posts can be filtered by their title.
     * Creates a post with a specific title and verifies search functionality.
     *
     * @author Behnam Moradi
     */
    public function testPostListCanBeFilteredByTitle(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Post::factory()->create([
            'title' => 'Target Post',
        ]);

        // Act
        $response = $this->getJson($this->getRoute() . '?search=title:Target&searchFields=title');

        // Assert
        $this->assertSuccessAPIResponse($response);

        self::assertCount(1, $response->json('result'));
        self::assertSame('Target Post', $response->json('result.0.title'));
    }

    /**
     * Test that posts are ordered correctly by created_at in descending order.
     * Creates posts with different timestamps and verifies the order.
     *
     * @author Behnam Moradi
     */
    public function testPostsAreOrderedByCreatedAtDescending(): void
    {
        // Arrange
        $this->actingAsAdmin();

        $oldPost = Post::factory()->create([
            'created_at' => now()->subDays(2),
            'title'      => 'Old Post',
        ]);

        $newPost = Post::factory()->create([
            'created_at' => now()->subDay(),
            'title'      => 'New Post',
        ]);

        $newestPost = Post::factory()->create([
            'created_at' => now(),
            'title'      => 'Newest Post',
        ]);

        // Act
        $response = $this->getJson($this->getRoute());

        // Assert
        $this->assertSuccessAPIResponse($response);

        $posts = $response->json('result');
        self::assertCount(3, $posts);

        // Verify the order is newest to oldest
        self::assertSame('Newest Post', $posts[0]['title']);
        self::assertSame('New Post', $posts[1]['title']);
        self::assertSame('Old Post', $posts[2]['title']);
    }

    /**
     * Get the API route for post listing.
     *
     * @return string The fully qualified URL for the index endpoint
     *
     * @author Behnam Moradi
     */
    private function getRoute(): string
    {
        return route('cms.api.admin.v3.post.index');
    }
}
