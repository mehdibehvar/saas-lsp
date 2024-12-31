<?php

namespace App\Core\Notify\Tests\Integration\EventNotifyConfig;

use App\Services\EventsMapService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BusinessEventNotifyConfigTest extends TestCase
{
    use DatabaseTransactions;

    public function testNotificationIsDispatchedForEachEvent(): void
    {
        // Arrange
        $events = EventsMapService::getInstance()->getEvents();
    }
}
