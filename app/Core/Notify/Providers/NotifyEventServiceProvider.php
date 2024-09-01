<?php

namespace App\Core\Notify\Providers;

use App\Core\Notify\Listeners\BusinessEventNotifier;
use App\Core\Notify\Listeners\SendSmsAfterRegisterEnrollment;
use App\Core\Notify\Services\SmsCode\Events\NewSmsCodeReceived;
use App\Core\Notify\Services\SmsCode\Listeners\SubmitUserResponse;
use App\Core\Platform\Event\Entities\Event;
use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class NotifyEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        NewSmsCodeReceived::class  => [
            SubmitUserResponse::class,
        ],
        EnrollmentRegistered::class => [
            SendSmsAfterRegisterEnrollment::class,
        ],
    ];

    public function listens()
    {
        $listen = [];
        $events = Event::getAllBusinessEvents();
        if (is_array($events) && !empty($events)) {
            foreach ($events as $event) {
                $listen[$event] = [BusinessEventNotifier::class];
            }
        }

        return array_merge($listen, $this->listen);
    }
}
