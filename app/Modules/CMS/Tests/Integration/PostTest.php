<?php

namespace App\Modules\CMS\Tests\Integration;
use Tests\TestCase;
use App\Modules\CMS\Entities\Post;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\Concerns\InteractsWithDatabase;

class PostTest extends TestCase
{
    use DatabaseTransactions,InteractsWithDatabase;

    /** @test */
    public function creating_a_post():void
    {
        //arrange
        $post= Post::factory()->make();

        //act
        $post->save();

        //arrange
        $this->assertDatabaseHas(
            $post->getTable(),
            [
                $post->getKeyName() => $post->getKey()
            ]
        );
    }

}
