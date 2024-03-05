<?php

namespace App\Modules\CMS\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Modules\CMS\Services\HookFileCacheManager;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateHookFileCache implements ShouldQueue
{
    public function handle(BusinessEvent $event)
    {
        $hook = $event->hook;

        $hookCacheFileService = new HookFileCacheManager($hook);

        $hookCacheFileService->create();
    }
}
