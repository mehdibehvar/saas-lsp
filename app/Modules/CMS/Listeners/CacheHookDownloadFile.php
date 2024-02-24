<?php

namespace App\Modules\CMS\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use Illuminate\Contracts\Queue\ShouldQueue;

class CacheHookDownloadFile implements ShouldQueue
{
    public function __construct()
    {

    }

    public function handle(BusinessEvent $event)
    {
        $hook = $event->hook;

        if($this->hookCacheDownloadFileExists()){

        }
    }

    private function hookCacheDownloadFileExists()
    {

    }
}
