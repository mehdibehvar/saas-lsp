<?php

namespace App\Modules\CMS\Tests\Feature;
use Tests\TestCase;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\Post;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class PostTest extends TestCase
{
    use DatabaseTransactions;
    /** @test */
    public function posts_list():void
    {
        //arrange
        $posts = Post::factory()->create();

        //act
        $response = $this->get('api/v1/cms');

        //assert
        $response->assertSuccessful();
        $posts->each(fn(Post $post) => $response->assertJsonFragment([
            'id' => $post->getKey()
        ]));
    }

    /** @test */
    public function single_post():void
    {
        //arrange
        $post = Post::factory()->create();

        //act
        $response = $this->get('api/v1/cms/'.$post->getKey());

        //assert
        $response->assertSuccessful();
        $response->assertJsonFragment([
            "id"    => $post->getKey(),
            "title" => $post->title,
        ]);
    }

    /** @test */
    public function post_signal():void
    {
        //arrange
        $signalSender = User::factory()->create();
        $this->actingAs($signalSender);
        $post = Post::factory()->create();

        //act
        $response = $this->put(sprintf('api/v1/cms/%s/signal',$post->getKey()),[
            'type' => 'visit',
            'value' => 10
        ]);

        //assert
        $response->assertSuccessful();
        $response->assertJsonFragment([
            "message" => "اعمال شد"
        ]);
    }
}
