<?php

namespace App\Modules\OKB\Tests\Feature;
use Tests\TestCase;
use App\Core\User\Entities\User;
use App\Modules\OKB\Entities\OKBTopic;
use App\Modules\OKB\Entities\OKBReply;
use App\Core\SuperType\Entities\SuperType;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class OKBTopicTest extends TestCase
{
    use DatabaseTransactions,WithFaker;

    /** @test */
    public function creating_a_topic():void
    {
        //arrange
        $title = $this->faker->sentence();
        $type = SuperType::factory([
            'creator_id' => User::factory()->create()->getKey(),
            'entity' => OKBTopic::class
        ])->create();
        $content = $this->faker->text();


        //act
        $response = $this->be($this->createAnEmployee())->post(route('okb.topic.add'),[
            'title' => $title,
            'super_type' => $type->getKey(),
            'content' => $content,
            'is_public' => true,
        ]);

        //assert
        $response->assertSuccessful();
        $response->assertJson([
            'message' => 'تاپیک با موفقیت ذخیره شد'
        ]);
    }

    /** @test */
    public function showing_topics_list():void
    {
        //arrange
        $topics = OKBTopic::factory()->count(5)->create([
            'creator_id' => User::factory()->create()->getKey()
        ]);
        //act
        $response = $this->be($this->createAnEmployee())->get(route('okb.topic.list'));
        //assert
        $response->assertSuccessful();
        $topics->each(fn(OKBTopic $OKBTopic) => $response->assertSeeText($OKBTopic->title));
    }

    /** @test */
    public function show_a_single_topic_with_its_replies():void
    {
        //arrange
        $topicCreator = User::factory()->create();
        $topic = OKBTopic::factory()->create([
            'creator_id' => $topicCreator->getKey(),
            'super_type_id' => SuperType::factory()->create([
                'entity' => OKBTopic::class,
                'creator_id' => User::factory()->create()->getKey()
            ])->getKey()
        ]);
        $replier = User::factory()->create();
        $replies = OKBReply::factory()->count(5)->make([
            'replier_id' => $replier->getKey()
        ]);
        $topic->replies()->saveMany($replies);

        //act
        $response = $this->be($this->createAnEmployee())->get(route('okb.topic.screen',$topic));

        //assert
        $response->assertSuccessful();
        $response->assertSeeText($topic->title);
        $replies->each(fn(OKBReply $reply) => $response->assertSeeText($reply->title));
    }

    private function createAnEmployee(): User
    {
        $employee = User::factory()->create();
        Employee::factory()->create(
            [
                'user_id'     => $employee->getKey(),
                'position_id' => Position::factory()->create()->getKey(),
            ]
        );
        return $employee;
    }
}
