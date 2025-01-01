<?php

namespace App\Core\Notify\Tests\Integration\EventNotifyConfig;

use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Tests\EventDispatcher;
use App\Core\Platform\Event\Entities\Event;
use App\Services\EventsMapService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\ExpectationFailedException;
use Tests\TestCase;

class DispatchedEventNotifyConfigTest extends TestCase
{
    use DatabaseTransactions;
    use WithFaker;

    public static function eventsProvider(): array
    {
        $eventService = EventsMapService::getInstance(getcwd());
        $eventService->reset();

        return array_map(fn($event) => [$event], $eventService->getEvents());
    }

    /**
     * @dataProvider eventsProvider
     */
    public function testNotificationIsDispatchedForEachEvent(string $event): void
    {
        // Arrange
        config()->set(['services.sms.provider' => 'fake_sms']);
        config()->set(['queue.default' => 'sync']);

        // Arrange `EventNotifyConfig`
        $title = $this->faker->word();
        $message = $this->faker->sentence();
        $channel = NotificationChannel::SMS;
        $this->provideEventNotifyConfig(
            event  : $event,
            title  : $title,
            message: $message,
            channel: $channel
        );

        // Act
        try {
            resolve(EventDispatcher::class)->dispatch($event);
        } catch (\Throwable $exception) {
            $this->displayErrorMessage($event, $exception);
        }

        // Asserts
        $notification = Notification::query()
            ->where('title', '=', $title)
            ->where('type', '=', NotificationType::EventBase)
            ->latest()
            ->first();
        $this->assertNotNull($notification);
        $this->assertEquals(1, $notification->items->count());
        $notificationItem = $notification->items->first();
        $this->assertNotNull($notificationItem);
        $this->assertEquals($message, $notificationItem->message);
        $this->assertEquals($channel, $notificationItem->channel);
        $this->assertEquals(NotificationStatus::Sent, $notificationItem->status);
        $this->assertEquals(1, $notification->recipients->count());
    }

    private function displayErrorMessage(string $eventClass, \Throwable $e): void
    {
        $failureDescription = "\n\033[31m";
        $failureDescription .= "==============================\n";
        $failureDescription .= "❌  Error in Event {$eventClass}\n";
        $failureDescription .= "==============================\n";
        $failureDescription .= "Message: {$e->getMessage()}\n";
        $failureDescription .= "File: {$e->getFile()}\n";
        $failureDescription .= "Line: {$e->getLine()}\n";
        $failureDescription .= "==============================\n\n";
        $failureDescription .= "\033[0m";

        throw new ExpectationFailedException($failureDescription);
    }

    private function provideEventNotifyConfig(
        string              $event,
        string              $title,
        string              $message,
        NotificationChannel $channel,
    ): EventNotifyConfig {
        return EventNotifyConfig::factory()
            ->state(
                [
                    'title' => $title,
                    'event_id' => Event::query()
                        ->where('event', '=', $event)
                        ->first()
                        ->id,
                ]
            )
            ->asActive()
            ->hasChannels(1, [
                'channel' => $channel,
                'message' => $message,
            ])
            ->create();
    }
}
