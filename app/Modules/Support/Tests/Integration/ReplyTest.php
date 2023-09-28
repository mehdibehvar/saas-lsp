<?php

namespace App\Modules\Support\Tests\Integration;
use Tests\TestCase;
use Illuminate\Support\Carbon;
use App\Core\User\Entities\User;
use App\Core\Access\Entities\Role;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Modules\Support\Exceptions\ReplyVerificationException;

class ReplyTest extends TestCase
{
    use DatabaseTransactions;
    /** @test */
    public function verifying_a_reply():void
    {
        //arrange
        $creator = User::factory()->create();
        /** @var Topic $topic */
        $topic = Topic::factory()->create([
            'creator_id' => $creator->getKey(),
            'status'  => TopicStatus::OPENED
        ]);
        /** @var Reply $reply */
        $sut = Reply::factory()->create([
            'replier_id' => $creator->getKey(),
            'topic_id' => $topic->getKey()
        ]);


        //act
        $sut->verify();

        //assert
        $this->assertTrue($sut->isVerified());

    }

    /** @test */
    public function throw_an_exception_on_verifying_an_reply_which_its_topic_has_already_verified():void
    {
        //arrange
        $creator = User::factory()->create();
        /** @var Topic $topic */
        $topic = Topic::factory()->create([
            'creator_id' => $creator->getKey()
        ]);

        $verifiedReply = Reply::factory()->create([
            'replier_id' => $creator->getKey(),
            'topic_id' => $topic->getKey(),
            'is_verified' => true
        ]);

        /** @var Reply $reply */
        $sut = Reply::factory()->create([
            'replier_id' => $creator->getKey(),
            'topic_id' => $topic->getKey()
        ]);
        try {
            //act
            $sut->verify();
        }
        catch (\Exception $exception)
        {
            //assert
            $this->assertInstanceOf(ReplyVerificationException::class,$exception);
            return;
        }
        $this->fail('The  already verified reply, has been verified again!');
    }

    /** @test */
    public function can_be_edited_by_administrator():void
    {
        //arrange
        $topicCreator = User::factory()->create();
        /** @var Role $administratorRole */
        $administratorRole = Role::factory()->create([
            'name_en' => 'administrator'
        ]);
        /** @var User $administrator */
        $administrator = User::factory()->create();
        $administrator->setRoles([$administratorRole->name_en]);
        $administrator->save();
        /** @var Topic $topic */
        $topic = Topic::factory()->create([
            'creator_id' => $topicCreator->getKey()
        ]);
        /** @var Reply $reply */
        $sut = Reply::factory()->create([
            'replier_id' => $topicCreator->getKey(),
            'topic_id' => $topic->getKey(),
            'replied_at' => Carbon::now()->sub('10 minutes')
        ]);

        //act
        $result = $sut->canEditBy($administrator);

        //assert
        $this->assertTrue($result);
    }

    /** @test */
    public function can_be_edited_by_reply_sender():void
    {
        //arrange
        $topicCreator = User::factory()->create();
        $replySender = User::factory()->create();
        /** @var Topic $topic */
        $topic = Topic::factory()->create([
            'creator_id' => $topicCreator->getKey()
        ]);
        /** @var Reply $reply */
        $sut = Reply::factory()->create([
            'replier_id' => $replySender->getKey(),
            'topic_id' => $topic->getKey(),
            'replied_at' => Carbon::now()->sub('10 minutes')
        ]);

        //act
        $result = $sut->canEditBy($replySender);

        //assert
        $this->assertTrue($result);
    }

    /** @test */
    public function can_not_be_edited_by_some_else():void
    {
        //arrange
        $creator = User::factory()->create();
        /** @var Topic $topic */
        $topic = Topic::factory()->create([
            'creator_id' => $creator->getKey()
        ]);
        /** @var Reply $reply */
        $sut = Reply::factory()->create([
            'replier_id' => $creator->getKey(),
            'topic_id' => $topic->getKey(),
            'replied_at' => Carbon::now()->sub('10 minutes')
        ]);
        $someOneElse = User::factory()->create();

        //act
        $result = $sut->canEditBy($someOneElse);

        //assert
        $this->assertFalse($result);
    }

    /** @test */
    public function can_not_be_edited_after_allowed_time_window_to_edit():void
    {
        //arrange
        $creator = User::factory()->create();
        /** @var Topic $topic */
        $topic = Topic::factory()->create([
            'creator_id' => $creator->getKey()
        ]);
        /** @var Reply $reply */
        $sut = Reply::factory()->create([
            'replier_id' => $creator->getKey(),
            'topic_id' => $topic->getKey(),
            'replied_at' => Carbon::now()->sub('25 hours')
        ]);

        //act
        $result = $sut->canEditBy($creator);

        //assert
        $this->assertFalse($result);
    }

    /**
     * @test
     * @dataProvider allowedRoles
     */
    public function can_be_edited_by_user_owner_if_user_has_allowed_roles_and_edit_time_is_out_of_editable_window(string $allowedRole):void
    {
        //arrange
        $topicCreator = User::factory()->create();
        /** @var Role $administratorRole */
        $role = Role::factory()->create([
            'name_en' => $allowedRole
        ]);
        /** @var User $administrator */
        $replySender = User::factory()->create();
        $replySender->setRoles([$role->name_en]);
        $replySender->save();
        /** @var Topic $topic */
        $topic = Topic::factory()->create([
            'creator_id' => $topicCreator->getKey()
        ]);
        /** @var Reply $reply */
        $sut = Reply::factory()->create([
            'replier_id' => $replySender->getKey(),
            'topic_id' => $topic->getKey(),
            'replied_at' => Carbon::now()->sub('25 hours')
        ]);

        //act
        $result = $sut->canEditBy($replySender);

        //assert
        $this->assertTrue($result);
    }

    public function allowedRoles():array
    {
        return [
            ['teacher'],
            ['mentor']
        ];
    }
}
