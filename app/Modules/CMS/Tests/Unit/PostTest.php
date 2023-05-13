<?php

namespace App\Modules\CMS\Tests\Unit;
use Tests\TestCase;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostSignal;
use Illuminate\Foundation\Testing\WithFaker;

class PostTest extends TestCase
{
    use WithFaker;

    /**
     * @test
     * @dataProvider providePostSignals
     */
    public function post_signals($expectedSignal,$expectedCount):void
    {
        //arrange
        /** @var Post $post */
        $post = Post::factory()->make();

        //act
        $post->signal($expectedSignal,$expectedCount);

        //arrange
        $postMeta = $post->getMetaAsArray();
        $this->assertEquals($expectedCount,$postMeta[$expectedSignal]);

    }

    public function providePostSignals():array
    {
        return [
            ['visit',10],
            ['rate',5],
            ['like',8],
            ['dislike',7],
            ['bookmark',4]
        ];
    }
}
