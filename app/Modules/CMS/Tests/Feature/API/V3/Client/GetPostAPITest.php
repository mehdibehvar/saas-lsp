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
use Tests\APITestInterface;

/**
 * @internal
 *
 * @coversNothing
 */
final class GetPostAPITest extends APITestBase implements APITestInterface
{
    public function testGetPostDetails(): void
    {
        // Arrange
        $post = Post::factory()
            ->state(
                [
                    'status'       => PostStatus::Published,
                    'published_at' => now()->subDay(),
                ]
            )
            ->forUser()
            ->forCreator()
            ->create()
        ;

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($post->id))
        ;

        // Assert
        $result = $response->json('result');
        $response->assertOk();
        self::assertTrue($response->json('status'));
        self::assertSame($post->id, $result['id']);
        self::assertIsArray($result['user']);
        self::assertSame($post->author_id, $result['user']['id']);
    }

    private function getRoute(int $id): string
    {
        return route('cms.api.client.v3.post.show', [
            'id' => $id,
        ]);
    }
}
