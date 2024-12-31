<?php

namespace App\Core\Notify\Tests\Integration\EventNotifyConfig;

use App\Core\Notify\Tests\EventDispatcher;
use App\Services\EventsMapService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BusinessEventNotifyConfigTest extends TestCase
{
    use DatabaseTransactions;

    public function testNotificationIsDispatchedForEachEvent(): void
    {
        // Arrange
        config()->set(['services.sms.provider' => 'fake_sms']);
        $events = EventsMapService::getInstance()->getEvents();

        foreach ($events as $event) {
            // Arrange `EventNotifyConfig`



            // Act
            resolve(EventDispatcher::class)->dispatch($event);
        }
    }
}
