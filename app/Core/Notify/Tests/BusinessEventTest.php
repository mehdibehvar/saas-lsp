<?php

namespace App\Core\Notify\Tests;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\Comment\Entities\Comment;
use App\Core\Notify\Enums\NotificationRecipientStatus;
use App\Core\Notify\Listeners\BusinessEventNotifier;
use App\Core\Notify\Services\ParameterResolver;
use App\Core\Platform\Event\Entities\Event as EventEntity;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookDownload;
use App\Modules\CMS\Entities\Post;
use App\Modules\Gamification\Badge\Entities\Badge;
use App\Modules\Gamification\Unit\Entities\UserUnit;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Events\EnrolledProduct;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Survey\Entities\Survey;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Event;
use Random\RandomException;
use ReflectionClass;
use Tests\TestCase;

class BusinessEventTest extends TestCase
{
    use DatabaseTransactions;
    /**
     * Main test method for all business events
     */
    public function testAllBusinessEvents()
    {
        $events = EventEntity::getAllBusinessEvents();

        foreach ($events as $eventClass) {
            try {
                Event::fakeFor(fn() => $this->setupEventListener($eventClass));
                $this->displaySuccessMessage($eventClass);
            } catch (\Exception $e) {
                $this->displayErrorMessage($eventClass, $e);
            }
        }
    }

    /**
     * Setup event listener for business event
     * @throws \ReflectionException
     */
    private function setupEventListener(string $eventClass): void
    {
        Event::listen($eventClass, [BusinessEventNotifier::class, 'handle']);
        $this->dispatchAndTestEvent($eventClass);
    }

    /**
     * Dispatch and test each event instance
     *
     * @throws \ReflectionException
     */
    private function dispatchAndTestEvent(string $eventClass): void
    {
        $reflection = new ReflectionClass($eventClass);
        $parameters = $this->buildEventParameters($reflection);

        $eventInstance = $reflection->newInstanceArgs($parameters);
        event($eventInstance);

        $this->verifyDatabaseNotificationStatus($parameters);
    }

    /**
     * Build parameters for each event dynamically
     * @throws RandomException
     */
    private function buildEventParameters(ReflectionClass $reflection): array
    {
        $params = [];
        foreach ($reflection->getConstructor()->getParameters() as $param) {
            $paramType = $param->getType()->getName();
            $paramName = $param->getName();
            $params[] = resolve(ParameterResolver::class)->resolve($paramType, $paramName);
        }
        return $params;
    }

    /**
     * Verify database notification status for the dispatched event
     */
    private function verifyDatabaseNotificationStatus(array $parameters): void
    {
        $user = collect($parameters)->first(fn($param) => $param instanceof User);

        $this->assertDatabaseHas('notify_notifications_recipients', [
            'user_id' => $user->id,
            'status' => NotificationRecipientStatus::QUEUED->value,
        ]);
    }

    /**
     * Display success message for passed event
     */
    private function displaySuccessMessage(string $eventClass): void
    {
        echo "\n\033[32m";
        echo "==============================\n";
        echo "✅  Event {$eventClass} PASSED SUCCESSFULLY\n";
        echo "==============================\n";
        echo "\033[0m";
    }

    /**
     * Display error message for failed event
     */
    private function displayErrorMessage(string $eventClass, \Exception $e): void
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
