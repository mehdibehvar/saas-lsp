<?php

namespace App\Core\BPMS\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Core\BPMS\Shared\Events\WonTask;
use App\Core\BPMS\Shared\Listeners\CheckTasksIfWon;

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
