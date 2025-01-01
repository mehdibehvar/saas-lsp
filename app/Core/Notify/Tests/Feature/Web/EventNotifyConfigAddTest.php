<?php

namespace App\Core\Notify\Tests\Feature\Web;

use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Platform\Event\Entities\Event;
use App\Modules\CMS\Events\Posts\PostPublished;
use App\Modules\LMS\Product\Events\ProductCreated;
use App\Modules\Support\Events\TopicCreated;
use Tests\WebTestBase;

class EventNotifyConfigAddTest extends WebTestBase
{
    public function test_add_form_shows_excepted_content(): void
    {
        // Arrange
        $this->artisan('fetch:events');

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute())
        ;

        // Asserts
        $response->assertOk();
        $eventsTable = (new Event())->getTable();
        $this->assertDatabaseHas($eventsTable, [
            'event' => TopicCreated::class
        ]);
        $this->assertDatabaseHas($eventsTable, [
            'event' => PostPublished::class
        ]);
        $this->assertDatabaseHas($eventsTable, [
            'event' => ProductCreated::class
        ]);
        $response->assertSee(TopicCreated::toPersian());
        $response->assertSee(PostPublished::toPersian());
        $response->assertSee(ProductCreated::toPersian());
    }

    private function getRoute(): string
    {
        return route('core.eventNotifyConfig.add');
    }
}
