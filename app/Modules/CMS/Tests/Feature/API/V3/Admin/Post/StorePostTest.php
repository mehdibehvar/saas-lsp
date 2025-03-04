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

use App\Core\Term\Entities\Term;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use Tests\APITestBase;

/**
 * Test cases for the post creation endpoint in CMS Admin API V3.
 * Tests validation, authorization, and successful creation scenarios.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class StorePostTest extends APITestBase
{
    /**
     * Test successful post creation by an admin user.
     * Verifies both API response and database state.
     *
     * @author Behnam Moradi
     */
    public function testAdminCanSuccessfullyCreatePost(): void
    {
        // Arrange
        $this->actingAsAdmin();
        $data = $this->getDefaultPostData();

        // Act
        $response = $this->postJson($this->getRoute(), $data);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $this->assertDatabaseHas('cms_posts', [
            'title'      => $data['post_title'],
            'slug'       => $data['slug'],
            'creator_id' => $this->user->id,
        ]);
    }

    /**
     * Test that unauthorized users cannot create posts.
     * Verifies that clients cannot access the post creation endpoint.
     *
     * @author Behnam Moradi
     */
    public function testUnauthorizedUserCannotCreatePost(): void
    {
        // Arrange
        $data = $this->getDefaultPostData();

        // Act
        $response = $this->postJson($this->getRoute(), $data);

        // Assert
        $response->assertForbidden();
    }

    /**
     * Test validation for duplicate slug entries.
     * Verifies that posts with duplicate slugs are rejected.
     *
     * @author Behnam Moradi
     */
    public function testPostCreationFailsWithDuplicatedSlug(): void
    {
        // Arrange
        $this->actingAsAdmin();
        Post::factory()->create([
            'slug' => 'test-post',
        ]);
        $data = $this->getDefaultPostData();

        // Act
        $response = $this->postJson($this->getRoute(), $data);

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
     * Required fields: slug, wp_slug, content, type, creator_id, author_id, title.
     *
     * @author Behnam Moradi
     */
    public function testPostCreationRequiresAllMandatoryFields(): void
    {
        // Arrange
        $this->actingAsAdmin();

        // Act
        $response = $this->postJson($this->getRoute(), []);

        // Assert
        $response->assertStatus(422);
        $response->assertJson([
            'errors' => [
                [
                    'field' => 'slug',
                ],
                [
                    'field' => 'type',
                ],
                [
                    'field' => 'author_id',
                ],
                [
                    'field' => 'post_title',
                ],
                [
                    'field' => 'status',
                ],
                [
                    'field' => 'main_category',
                ],
            ],
        ]);
    }

    /**
     * Get default post data for testing.
     * Provides a base set of valid post data that can be overridden.
     *
     * @param array $overrides Optional array of fields to override default values
     *
     * @return array Complete post data with any provided overrides
     *
     * @author Behnam Moradi
     */
    private function getDefaultPostData(array $overrides = []): array
    {
        return array_merge([
            'post_title'    => 'Test Post',
            'slug'          => 'test-post',
            'type'          => PostType::Post,
            'main_category' => Term::factory()->create()->id,
            'content'       => 'Test content for the post',
            'excerpt'       => 'Test excerpt',
            'wp_slug'       => 'test-post',
            'creator_id'    => $this->user->id ?? null,
            'author_id'     => $this->user->id ?? null,
            'status'        => PostStatus::Published,
        ], $overrides);
    }

    /**
     * Get the API route for post creation.
     *
     * @return string The fully qualified URL for the store endpoint
     *
     * @author Behnam Moradi
     */
    private function getRoute(): string
    {
        return route('cms.api.admin.v3.post.store');
    }
}
