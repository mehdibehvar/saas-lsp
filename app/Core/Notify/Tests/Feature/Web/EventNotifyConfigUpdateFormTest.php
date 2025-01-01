<?php

namespace App\Core\Notify\Tests\Feature\Web;

use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\EventNotifyConfigChannel;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Tests\EventsDataProvider;
use App\Core\Platform\Event\Entities\Event;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\WebTestBase;

class EventNotifyConfigUpdateFormTest extends WebTestBase
{
    use WithFaker;
    use EventsDataProvider;

    /**
     * @dataProvider eventsProvider
     */
    public function test_update_form_action(string $event): void
    {
        $eventModel = Event::factory()
            ->state(
                [
                    'event' => $event,
                ]
            )
            ->create();

        // Act
        $response = $this->actingAsAdmin()
            ->post($this->getRoute(), [
                'event' => $eventModel->id,
            ]);

        // Asserts
        $response->assertOk();
        $this->assertTrue($response->json('success'));
        $this->assertNotEmpty($response->json('data.html'));
        $this->assertTrue(
            str_contains(
                $response->json('data.html'),
                $event::toPersian()
            )
        );
    }

    private function getRoute(): string
    {
        return route('core.eventNotifyConfig.updateForm');
    }
}
