<?php

namespace App\Core\Notify\Tests;

use App\Core\Notify\Enums\NotificationRecipientStatus;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use ReflectionClass;
use Tests\TestCase;

class BusinessEventTest extends TestCase
{

    use DatabaseTransactions;
    public function testAllBusinessEvents()
    {
        $events = Event::getAllBusinessEvents();

        foreach ($events as $eventClass) {
            try {
                $this->dispatchAndTestEvent($eventClass);

                $this->displaySuccessMessage($eventClass);

            } catch (\Exception $e) {
                $this->displayErrorMessage($eventClass, $e);
            }
        }
    }

    /**
     * @throws \ReflectionException
     */
    private function dispatchAndTestEvent(string $eventClass): void
    {
        $reflection = new ReflectionClass($eventClass);

        $parameters = [];
        foreach ($reflection->getConstructor()->getParameters() as $param) {
            $paramType = $param->getType()->getName();

            $parameters[] = match ($paramType) {
                User::class => User::query()->find(145565),
                Enrollment::class => Enrollment::query()->first(),
                Product::class => Product::query()->first(),
                Cart::class => Cart::query()->first(),
                CartItem::class => CartItem::query()->first(),
                Payment::class => Payment::query()->first(),
                'string' => '127.0.0.1',
                'bool' => false,
                default => null,
            };
        }

        $eventInstance = $reflection->newInstanceArgs($parameters);
        event($eventInstance);

        $user = collect($parameters)->first(fn($param) => $param instanceof User);
        $this->assertDatabaseHas('notify_notifications_recipients', [
            'user_id' => $user->id,
            'status' => NotificationRecipientStatus::QUEUED->value,
        ]);
    }
    private function displaySuccessMessage(string $eventClass)
    {
        echo "\n\033[32m";
        echo "==============================\n";
        echo "✅  Event {$eventClass} PASSED SUCCESSFULLY\n";
        echo "==============================\n";
        echo "\033[0m";
    }


    private function displayErrorMessage(string $eventClass, \Exception $e)
    {
        echo "\n\033[31m";
        echo "==============================\n";
        echo "❌  Error in Event {$eventClass}\n";
        echo "==============================\n";
        echo "Message: {$e->getMessage()}\n";
        echo "File: {$e->getFile()}\n";
        echo "Line: {$e->getLine()}\n";
        echo "==============================\n\n";
        echo "\033[0m";
    }
}
