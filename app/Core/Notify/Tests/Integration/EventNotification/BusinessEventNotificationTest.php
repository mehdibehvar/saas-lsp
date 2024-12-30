<?php

namespace App\Core\Notify\Tests\Integration\EventNotification;

use App\Services\EventsMapService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BusinessEventNotificationTest extends TestCase
{
    use DatabaseTransactions;

    public function testNotificationIsDispatchedForEachEvent(): void
    {
        // Arrange
        $events = EventsMapService::getInstance()->getEvents();
    }
}
