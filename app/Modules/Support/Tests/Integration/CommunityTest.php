<?php

namespace App\Modules\Support\Tests\Integration;


use Tests\TestCase;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Entities\Community;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\Concerns\InteractsWithDatabase;

class CommunityTest extends TestCase
{
    use InteractsWithDatabase;
    use DatabaseTransactions;

    /** @test */
    public function creating_a_community():void
    {
        //assert
        $community = Community::factory()->make();

        //act
        $community->save();

        //assert
        $this->assertDatabaseHas($community->getTable(),[
            $community->getKeyName()  => $community->getKey()
        ]);
    }

    /** @test */
    public function community_can_be_a_parent_of_another_one():void
    {
        //arrange
        /** @var Community $parent */
        $parent = Community::factory()->create();
        /** @var Community $child */
        $child = Community::factory()->create();

        //act
        $child->parent()->associate($parent);

        //assert
        $this->assertEquals($parent->getKey(),$child->parent_id);

    }

    /** @test */
    public function community_can_have_many_topics():void
    {
        //arrange
        $topicsCount = 5;
        $creator = User::factory()->create();
        /** @var Community $community */
        $community = Community::factory()->create();
        $topics = Topic::factory($topicsCount)->create([
            'creator_id' => $creator->getKey()
        ]);

        //act
        $community->topics()->saveMany($topics);

        //assert
        $topics->each(function (Topic $topic){
            $this->assertDatabaseHas($topic->getTable(),[
                'id' => $topic->getKey()
            ]);
        });
    }
}
