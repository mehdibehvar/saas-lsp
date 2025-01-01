<?php

namespace App\Core\Notify\Tests\Feature\Web;

use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Platform\Event\Entities\Event;
use App\Modules\CMS\Events\Posts\PostPublished;
use App\Modules\LMS\Product\Events\ProductCreated;
use App\Modules\Support\Events\TopicCreated;
use Tests\WebTestBase;

class EventNotifyConfigEditTest extends WebTestBase
{
    public function test_edit_form_shows_excepted_content(): void
    {
        // Arrange
        $this->artisan('fetch:events');
        $eventNotifyConfig = EventNotifyConfig::factory()
            ->hasChannels(1, ['channel' => NotificationChannel::SMS])
            ->create();

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute($eventNotifyConfig))
        ;

        // Asserts
        $response->assertOk();
        $response->assertSee($eventNotifyConfig->event->event::toPersian());
        $response->assertSee($eventNotifyConfig->sms_content);
    }

    private function getRoute(EventNotifyConfig $eventNotifyConfig): string
    {
        return route('core.eventNotifyConfig.edit', $eventNotifyConfig->id);
    }
}
