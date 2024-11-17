<?php

namespace App\Core\Platform\Event\Commands;

use App\Core\Platform\Event\Listeners\FetchEvents as FetchEventsListener;
use Illuminate\Console\Command;

class FetchEvents extends Command
{
    protected $signature = 'fetch:events';

    protected $description = 'Register or update events into database';

    public function handle()
    {
        $this->info(' ');
        $this->info('Starting ...');
        resolve(FetchEventsListener::class)->handle();
        $this->info('DONE!');
    }
}
