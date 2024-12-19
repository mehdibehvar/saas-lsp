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

namespace App\Modules\CMS\Tests\Feature\API\V3\Client\Post;

use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use Tests\APITestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class IndexPostTest extends APITestBase
{
    public function testCanListPosts(): void
    {
        // Arrange
        Post::factory()->count(3)->create([
            'status' => PostStatus::Published,
            'type'   => PostType::Post,
        ]);

        // Act
        $response = $this->actingAsGuess()->getJson($this->getRoute());

        // Assert
        $this->assertSuccessAPIResponse($response);
    }

    public function testCanPaginatePosts(): void
    {
        // Arrange
        Post::factory()->count(15)->create([
            'status' => PostStatus::Published,
        ]);

        // Act
        $response = $this->actingAsGuess()->getJson($this->getRoute([
            'page' => 2,
        ]));

        // Assert
        $this->assertSuccessAPIResponse($response);
        self::assertSame(2, $response->json('result.meta.pagination.current_page'));
        $response->assertJsonStructure([
            'result' => [
                'meta' => [
                    'pagination' => [
                        'total',
                        'count',
                        'per_page',
                        'current_page',
                        'total_pages',
                        'links',
                    ],
                ],
            ],
        ]);
    }

    public function testCanFilterPostsByType(): void
    {
        // Arrange
        Post::factory()->count(2)->create(
            [
                'type' => PostType::Post,
            ]
        );
        Post::factory()->count(3)->create(
            [
                'type' => PostType::Podcast,
            ]
        );

        // Act
        $response = $this->actingAsGuess()->getJson($this->getRoute([
            'search'       => 'type:podcast',
            'searchFields' => 'type',
        ]));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $result = collect($response->json('result'));
        unset($result['meta']);
        $result->each(function ($item): void {
            $this->assertSame(
                PostType::Podcast->value,
                $item['type']['value'],
                'All items should have podcast type'
            );
        });
    }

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
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        // Remove meta key
        unset($result['meta']);
        foreach ($result as $post) {
            self::assertSame(PostStatus::Published->value, $post['status']['value']);
        }
    }

    protected function getRoute(array $params = []): string
    {
        return route('cms.api.client.v3.post.index', $params);
    }
}
