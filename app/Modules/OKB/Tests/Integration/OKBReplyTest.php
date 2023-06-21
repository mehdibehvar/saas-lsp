<?php

namespace App\Modules\OKB\Tests\Integration;
use Tests\TestCase;
use App\Core\User\Entities\User;
use App\Modules\OKB\Entities\OKBReply;
use App\Modules\OKB\Entities\OKBTopic;
use App\Core\SuperType\Entities\SuperType;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\Concerns\InteractsWithDatabase;

class OKBReplyTest extends TestCase
{
    use InteractsWithDatabase,DatabaseTransactions;

    /** @test */
    public function creating_a_okb_reply():void
    {
        //arrange
        $okbReply = OKBReply::factory()->make([
            'replier_id' => User::factory()->create()->getKey(),
            'okb_topic_id' => OKBTopic::factory()->create([
                'super_type_id' => SuperType::factory()->create([
                    'creator_id' => User::factory()->create()->getKey(),
                    'entity'     => OKBTopic::class
                ])->getKey()
            ])->getKey()
        ]);

        //act
        $okbReply->save();

        //assert
        $this->assertDatabaseHas(
            $okbReply->getTable(),
            [
                $okbReply->getKeyName() => $okbReply->getKey()
            ]
        );
    }
}
