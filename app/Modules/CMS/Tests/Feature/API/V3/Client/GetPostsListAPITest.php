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

namespace App\Modules\CMS\Tests\Feature\API\V3\Client;

use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use Tests\APITestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class GetPostsListAPITest extends APITestBase
{
    /**
     * Test that the API returns a list of posts.
     */
    public function testGetPostsListReturnsPosts(): void
    {
        // Arrange
        Post::factory()
            ->state([
                'status'       => PostStatus::Published,
                'published_at' => now()->subDay(),
            ])
            ->forUser()
            ->forCreator()
            ->create()
        ;

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute())
        ;

        // Assert
        $this->assertSuccessAPIResponse($response);
    }

    // Test that the API returns a list of published posts.
    public function testGetPostsListReturnsPublishedPosts(): void
    {
        // Arrange
        Post::factory()
            ->state([
                'status'       => PostStatus::Published,
                'published_at' => now()->subDay(),
            ])
            ->forUser()
            ->forCreator()
            ->create()
        ;

        Post::factory()
            ->state([
                'status' => PostStatus::Draft,
            ])
            ->forUser()
            ->forCreator()
            ->create()
        ;

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute([
                'search' => 'status:published',
            ]))
        ;

        // Assert
        $response->assertOk();
        $result = $response->json('result');
        // Remove meta key
        unset($result['meta']);
        foreach ($result as $post) {
            self::assertSame(PostStatus::Published->value, $post['status']['value']);
        }
    }

    private function getRoute(array $params = []): string
    {
        return route('cms.api.client.v3.post.index', $params);
    }
}
