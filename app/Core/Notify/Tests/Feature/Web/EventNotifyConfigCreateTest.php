<?php

namespace App\Core\Notify\Tests\Feature\Web;

use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\EventNotifyConfigChannel;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Entities\User;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\WebTestBase;

class EventNotifyConfigCreateTest extends WebTestBase
{
    use WithFaker;

    public function test_create_action(): void
    {
        // Arrange
        $event = Event::factory()->create();
        $userIdColumn = 'users.id';
        $title = $this->faker->word;
        $channel = NotificationChannel::SMS->value;
        $contentSms = $this->faker->sentence();

        // Act
        $response = $this->actingAsAdmin()
            ->post($this->getRoute(), [
                'event' => $event->id,
                'user_id_column' => $userIdColumn,
                'is_active' => 'on',
                'title' => $title,
                'channels' => [$channel],
                'content_sms' => $contentSms,
            ]);

        // Asserts
        $eventNotifyTable = (new EventNotifyConfig())->getTable();
        $eventNotifyChannelsTable = (new EventNotifyConfigChannel())->getTable();
        $response->assertOk();
        $this->assertDatabaseHas($eventNotifyTable, [
            'creator_id' => $this->user->id,
            'entity_type' => null,
            'entity_id' => null,
            'event_id' => $event->id,
            'user_id_column' => $userIdColumn,
            'is_active' => 1,
            'title' => $title,
        ]);
        $this->assertDatabaseHas($eventNotifyChannelsTable, [
            'channel' => $channel,
            'message' => $contentSms,
        ]);
    }

    private function getRoute(): string
    {
        return route('core.eventNotifyConfig.store');
    }
}
