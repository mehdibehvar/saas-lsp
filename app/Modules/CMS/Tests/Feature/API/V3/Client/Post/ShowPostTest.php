<?php

declare(strict_types=1);

namespace App\Modules\CMS\Tests\Feature\API\V3\Client\Post;

use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use Tests\APITestBase;

class ShowPostTest extends APITestBase
{
    public function testCanShowPostById(): void
    {
        // Arrange
        $post = Post::factory()->create([
            'status' => PostStatus::Published,
            'type' => PostType::Post,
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
            ]
        ]);

        $result = $response->json('result');
        $this->assertEquals($post->id, $result['id']);
        $this->assertEquals($post->slug, $result['slug']);
    }

    protected function getRoute(int $id): string
    {
        return route('cms.api.client.v3.post.show', ['id' => $id]);
    }
}
