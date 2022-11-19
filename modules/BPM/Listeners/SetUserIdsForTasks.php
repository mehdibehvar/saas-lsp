<?php

namespace Modules\BPM\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Carbon;
use Modules\BPM\Entities\Task;

class SetUserIdsForTasks
{
    const DAYS_TO_CHECK = 30;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $tasks = Task::whereNull('user_id')->where('created_at','>',Carbon::now()->subDays(self::DAYS_TO_CHECK))->get();

        foreach ($tasks as $task)
            $task->setUserIdIfExists();
    }
}
