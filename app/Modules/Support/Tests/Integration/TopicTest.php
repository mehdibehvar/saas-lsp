<?php

namespace App\Modules\Support\Tests\Integration;
use Tests\TestCase;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Enums\TopicStatus;
use App\Core\User\Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Modules\Support\Database\Factories\TopicFactory;
use App\Modules\Support\Database\Factories\ReplyFactory;
use Illuminate\Foundation\Testing\Concerns\InteractsWithDatabase;

class TopicTest extends TestCase
{
    use InteractsWithDatabase;
    use DatabaseTransactions;
    /** @test */
    public function creating_a_topic():void
    {
        //arrange
        $creator = User::factory()->create();

        /** @var Topic $topic */
        $topic = Topic::factory()->make([
            'creator_id' => $creator->id,
            'status' => TopicStatus::OPENED
        ]);
        //act
        $topic->save();

        //assert
        $this->assertDatabaseHas($topic->getTable(),[
            'id' => $topic->id,
            'status' => $topic->status
        ]);

    }

    /** @test */
    public function adding_reply_to_a_topic():void
    {
        //arrange
        $creator = User::factory()->create();
        $replySender = User::factory()->create();
        /** @var Topic $topic */
        $topic = Topic::factory()->create([
            'creator_id'  => $creator->id,
            'status' => TopicStatus::OPENED
        ]);
        $reply = Reply::factory()->make([
            'replier_id' => $replySender->getKey()
        ]);

        //act
        $topic->replies()->save($reply);

        //assert
        $this->assertTrue($topic->replies()->exists());
        $this->assertTrue($topic->replies->contains(function(Reply $topicReply)use($reply){
            return $topicReply->getKey() === $reply->getKey();
        }));
    }

}
