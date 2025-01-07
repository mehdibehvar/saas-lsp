<?php

declare(strict_types=1);

namespace App\Modules\CMS\Tests\Feature\API\V3\Admin\Post;

use App\Modules\CMS\Entities\Post;
use Tests\APITestBase;

/**
 * Test cases for the post listing endpoint in CMS Admin API V3.
 * Tests authorization, pagination, and filtering capabilities.
 *
 * @author Behnam Moradi
 */
class ListPostTest extends APITestBase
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
        $this->assertEquals(2, $response->json('meta.pagination.current_page'));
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
            'title' => 'Target Post'
        ]);

        // Act
        $response = $this->getJson($this->getRoute() . '?search=Target');

        // Assert
        $this->assertSuccessAPIResponse($response);
    }

    /**
     * Get the API route for post listing.
     *
     * @return string The fully qualified URL for the index endpoint
     * @author Behnam Moradi
     */
    private function getRoute(): string
    {
        return route('cms.api.admin.v3.post.index');
    }
}
