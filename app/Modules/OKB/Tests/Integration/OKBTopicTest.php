<?php

namespace App\Modules\OKB\Tests\Integration;
use Tests\TestCase;
use App\Core\User\Entities\User;
use App\Modules\OKB\Entities\OKBTopic;
use App\Modules\OKB\Entities\OKBReply;
use App\Core\SuperType\Entities\SuperType;

class OKBTopicTest extends TestCase
{
    /** @test */
    public function creating_a_okb_topic():void
    {
        //arrange
        $creator = User::factory()->create();
        $superType = SuperType::factory()->create([
            'creator_id' => $creator->getKey(),
            'entity' => OKBTopic::class
        ]);

        $okbTopic = OKBTopic::factory()->make([
            'creator_id'    => $creator->getKey(),
            'super_type_id' => $superType->getKey(),
        ]);

        //act
        $okbTopic->save();

        //assert
        $this->assertDatabaseHas($okbTopic->getTable(),[
            $okbTopic->getKeyName() => $okbTopic->getKey()
        ]);
    }

    /**
     * @test
     * @dataProvider initialsAndIncreasedViews
     */
    public function increase_okb_topic_views($initialViewsCount, $expectedViewsCount):void
    {
        //arrange
        $creator = User::factory()->create();
        $superType = SuperType::factory()->create([
            'creator_id' => $creator->getKey(),
            'entity' => OKBTopic::class
        ]);
        /** @var OKBTopic $okbTopic */
        $okbTopic = OKBTopic::factory()->create([
            'creator_id'    => $creator->getKey(),
            'super_type_id' => $superType->getKey(),
            'views'         => $initialViewsCount
        ]);

        //act
        $okbTopic->increaseViewsCountByOne();

        //assert

        $this->assertDatabaseHas($okbTopic->getTable(),[
            $okbTopic->getKeyName() => $okbTopic->getKey(),
            'views'  => $expectedViewsCount
        ]);


    }

    /** @test */
    public function many_replies_could_belongs_to_a_topic():void
    {
        //arrange
        $creator = User::factory()->create();
        $superType = SuperType::factory()->create([
            'creator_id' => $creator->getKey(),
            'entity' => OKBTopic::class
        ]);
        /** @var OKBTopic $okbTopic */
        $okbTopic = OKBTopic::factory()->create([
            'creator_id'    => $creator->getKey(),
            'super_type_id' => $superType->getKey(),
        ]);
        $expectedReplies = 5;
        $replies = OKBReply::factory()->count($expectedReplies)->make([
            'replier_id' => User::factory()->create()->getKey()
        ]);

        //act
        $okbTopic->replies()->saveMany($replies);

        //assert
        $this->assertCount($expectedReplies,$okbTopic->replies);

    }

    public function initialsAndIncreasedViews():array
    {
        return [
             [0,1],
            [20,21],
            [5,6]
        ];
    }
}
