<?php

namespace App\Modules\BPM\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Modules\BPM\Events\WonTask;
use App\Modules\BPM\Listeners\CheckTasksIfWon;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        WonTask::class => [
            CheckTasksIfWon::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}
