<?php

namespace App\Core\Platform\EntitiesMap\Commands;

use App\Core\Platform\EntitiesMap\Listeners\FetchEntitiesMap as FetchEntitiesMapListener;
use Illuminate\Console\Command;

class FetchEntitiesMap extends Command
{
    protected $signature = 'fetch:entitiesMap';

    protected $description = 'Register or update entities map into database';

    public function handle()
    {
        $this->info(' ');
        $this->info('Starting ...');
        FetchEntitiesMapListener::dispatch();
        $this->info('DONE!');
    }
}
