<?php

namespace App\Modules\CMS\Tests\Feature\API\V3\Client;

use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use Tests\APITestBase;
use Tests\APITestInterface;

class GetPostAPITest extends APITestBase implements APITestInterface
{
    /**
     * @test
     */
    public function get_post_details(): void
    {
        // Arrange
        $post = Post::factory()
            ->state(
                [
                    'status' => PostStatus::Published,
                    'published_at' => now()->subDay(),
                ]
            )
            ->forUser()
            ->forCreator()
            ->create()
        ;

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($post->id));

        // Assert
        $result = $response->json('result');
        $response->assertStatus(200);
        $this->assertTrue($response->json('status'));
        $this->assertEquals($post->id, $result['id']);
        $this->assertTrue(is_array($result['user']));
        $this->assertEquals($post->author_id, $result['user']['id']);
    }

    private function getRoute(int $id): string
    {
        return route('cms.api.client.v3.post.show', ['id' => $id]);
    }
}
