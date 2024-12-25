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
final class ShowPostTest extends APITestBase
{
    public function testCanShowPostById(): void
    {
        // Arrange
        $post = Post::factory()->create([
            'status' => PostStatus::Published,
            'type'   => PostType::Post,
        ]);

        // Act
        $response = $this->actingAsGuess()->getJson($this->getRoute($post->id));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertJsonStructure([
            'result' => [
                'id',
                'slug',
                'title',
                'content',
                'type',
                'status',
                'created_at',
            ],
        ]);

        $result = $response->json('result');
        self::assertSame($post->id, $result['id']);
        self::assertSame($post->slug, $result['slug']);
    }

    protected function getRoute(int $id): string
    {
        return route('cms.api.client.v3.post.show', [
            'id' => $id,
        ]);
    }
}
