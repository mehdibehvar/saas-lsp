<?php

namespace App\Core\Notify\Tests\Feature\Web;

use App\Core\Notify\Entities\EventNotifyConfig;
use Tests\WebTestBase;

class EventNotifyConfigDeleteTest extends WebTestBase
{
    public function test_delete_action(): void
    {
        // Arrange
        /** @var EventNotifyConfig $eventNotifyConfig */
        $eventNotifyConfig = EventNotifyConfig::factory()
            ->create()
        ;

        // Act
        $response = $this->actingAsAdmin()
            ->post($this->getRoute($eventNotifyConfig))
        ;

        // Asserts
        $response->assertOk();
        $this->assertDatabaseMissing($eventNotifyConfig->getTable(), [
            'id' => $eventNotifyConfig->id
        ]);
    }

    private function getRoute(EventNotifyConfig $eventNotifyConfig): string
    {
        return route('core.eventNotifyConfig.delete', $eventNotifyConfig->id);
    }
}
