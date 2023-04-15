<?php

namespace App\Modules\Support\Tests\Feature;
use Tests\TestCase;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicStatus;
use App\Core\User\Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use App\Modules\Support\Database\Factories\TopicFactory;

class TopicTest extends TestCase
{
    use WithoutMiddleware;
    use DatabaseTruncation;

    /** @test */
    public function get_topics_list():void
    {
        //arrange
        $creator = User::factory()->create();
        $topics = Topic::factory()->count(2)->create([
            'creator_id' => $creator->getKey(),
            'status'     => TopicStatus::OPENED
        ]);

        //act
        $response = $this->get('/app/support/topic/list');

        //assert
        $response->assertSuccessful();
        $topics->each(fn(Topic $topic) =>  $response->assertSeeText($topics->first()->title));

    }
}
