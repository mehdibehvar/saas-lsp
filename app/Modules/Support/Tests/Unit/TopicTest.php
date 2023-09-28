<?php

namespace App\Modules\Support\Tests\Unit;
use Tests\TestCase;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Enums\TopicStatus;
use App\Core\User\Database\Factories\UserFactory;
use App\Modules\Support\Database\Factories\TopicFactory;
use App\Modules\Support\Database\Factories\ReplyFactory;

class TopicTest extends TestCase
{
    /** @test */
    public function resolving_a_topic():void
    {
        //arrange
        /** @var Topic $topic */
        $topic = Topic::factory()->make([
            'status' => TopicStatus::OPENED
        ]);
        $reply = Reply::factory()->make();

        //act
        $topic->resolve($reply);

        //assert
        $this->assertEquals(TopicStatus::RESOLVED,$topic->status);
    }

    /** @test */
    public function throw_an_exception_on_resolving_closed_topic():void
    {
        //arrange
        /** @var Topic $topic */
        $topic = Topic::factory()->make(['status' => TopicStatus::CLOSED]);
        $reply = Reply::factory()->make();
        try {
            //act
            $topic->resolve($reply);

        }catch (\Exception $exception)
        {
            //assert
            $this->assertInstanceOf(\RuntimeException::class,$exception);
            return;
        }
        $this->fail('The topic is resolved successfully!');

    }

    /** @test */
    public function closing_a_topic():void
    {
        //arrange
        /** @var Topic $topic */
        $topic = Topic::factory()->make(['status' => TopicStatus::OPENED]);
        $user = User::factory()->make();

        //act
        $topic->close($user);

        //assert
        $this->assertEquals(TopicStatus::CLOSED,$topic->status);
    }
    /**
     * @dataProvider addViewProvider
     * @test
     */
    public function increasing_topic_views($initValue,$finalValue):void
    {
        //arrange
        /** @var  Topic $topic */
        $topic = Topic::factory()->make(['views' => $initValue]);

        //act
        $topic->addViews();

        //assert
        $this->assertEquals($finalValue,$topic->views);
    }

    public function addViewProvider():array
    {
        return [
            [0,1],
            [10,11],
            [13,14]
        ];
    }
}
