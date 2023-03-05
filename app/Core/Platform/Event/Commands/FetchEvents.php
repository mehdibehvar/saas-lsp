<?php

namespace App\Core\Platform\Event\Commands;

use Illuminate\Console\Command;

class FetchEvents extends Command
{
    protected $signature = 'fetch:events';

    protected $description = 'Register or update events into database';

    public function handle()
    {
        $this->info('Starting ...');
        \App\Core\Platform\Event\Listeners\FetchEvents::dispatch();
        $this->info('DONE!');
    }
}
