<?php

namespace App\Core\Notify\Tests\Feature\Web;

use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\EventNotifyConfigChannel;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\WebTestBase;

class EventNotifyConfigUpdateTest extends WebTestBase
{
    use WithFaker;

    public function test_update_action(): void
    {
        // Arrange
        $eventNotifyConfig = EventNotifyConfig::factory()->create();
        $title = $this->faker->word;
        $mailTitle = $this->faker->word;
        $mailTheme = EmailTheme::Default->value;
        $channel = NotificationChannel::EMAIL->value;
        $contentEmail = $this->faker->sentence();

        // Act
        $response = $this->actingAsAdmin()
            ->post($this->getRoute($eventNotifyConfig), [
                'event' => $eventNotifyConfig->event_id,
                'user_id_column' => $eventNotifyConfig->user_id_column,
                'title' => $title,
                'channels' => [$channel],
                'content_mail' => $contentEmail,
                'payload' => [
                    'mail_title' => $mailTitle,
                    'mail_theme' => $mailTheme,
                ]
            ]);

        // Asserts
        $eventNotifyTable = (new EventNotifyConfig())->getTable();
        $eventNotifyChannelsTable = (new EventNotifyConfigChannel())->getTable();
        $response->assertOk();
        $this->assertDatabaseHas($eventNotifyTable, [
            'creator_id' => $eventNotifyConfig->creator_id,
            'is_active' => false,
            'title' => $title,
        ]);
        $this->assertDatabaseHas($eventNotifyChannelsTable, [
            'channel' => $channel,
            'message' => $contentEmail,
            'email_subject' => $mailTitle,
            'email_theme' => $mailTheme,
        ]);
    }

    private function getRoute(EventNotifyConfig $eventNotifyConfig): string
    {
        return route('core.eventNotifyConfig.update', $eventNotifyConfig->id);
    }
}
