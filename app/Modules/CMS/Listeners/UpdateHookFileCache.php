<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\CMS\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Modules\CMS\Services\HookCacheDownloadFileService;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateHookFileCache implements ShouldQueue
{
    public function handle(BusinessEvent $event): void
    {
        $hook = $event->hook;

        $hookCacheFileService = new HookCacheDownloadFileService($hook);

        $hookCacheFileService->update();
    }
}
