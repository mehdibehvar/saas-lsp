<?php
namespace App\Modules\Messenger\Providers;
use App\Modules\Messenger\Message\Entities\Message;
use App\Modules\Messenger\Message\Observers\MessageObserver;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class MessengerEventsServiceProvider extends ServiceProvider
{

    /**
     * The model observers for your application.
     *
     * @var array
     */
    protected $observers = [
        Message::class => [
            MessageObserver::class,
        ],
    ];
}
