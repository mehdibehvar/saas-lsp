<?php

namespace App\Core\Notify\Tests\Feature\Web;

use App\Core\General\Contracts\Events\BusinessEvent;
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
        /**@var BusinessEvent $event */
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
        $this->assertTrue(is_subclass_of($event, BusinessEvent::class));
        $this->assertTrue($response->json('success'));
        $html = $response->json('data.html');
        $this->assertNotEmpty($html);
        $this->assertTrue(
            str_contains($html, $event::toPersian())
        );
        $conditions = $event::actionConditions();
        if (! $conditions->isEmpty()) {
            foreach ($conditions as $condition) {
                $this->assertTrue(
                    str_contains($html, $condition->label)
                );
            }
        }

        $targetUsers = $event::targetUsers();
        if (! $targetUsers->isEmpty()) {
            foreach ($targetUsers as $targetUser) {
                $this->assertTrue(
                    str_contains($html, $targetUser->label)
                );
            }
        }
    }

    private function getRoute(): string
    {
        return route('core.eventNotifyConfig.updateForm');
    }
}
