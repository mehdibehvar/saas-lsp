<?php

namespace App\Core\Notify\Tests\Feature\Web;

use App\Core\Notify\Entities\EventNotifyConfig;
use Tests\WebTestBase;

class EventNotifyConfigListTest extends WebTestBase
{
    public function test_list_shows_excepted_content(): void
    {
        // Arrange
        /** @var EventNotifyConfig[] $eventNotifyConfigs */
        $eventNotifyConfigs = EventNotifyConfig::factory()
            ->count(10)
            ->create()
        ;

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute())
        ;

        // Asserts
        $response->assertOk();
        foreach ($eventNotifyConfigs as $eventNotifyConfig) {
            $response->assertSee($eventNotifyConfig->title);
            $response->assertSee($eventNotifyConfig->event->name_fa);
            $response->assertSee($eventNotifyConfig->event->name_en);
        }
    }

    private function getRoute(): string
    {
        return route('core.eventNotifyConfig.list');
    }
}
