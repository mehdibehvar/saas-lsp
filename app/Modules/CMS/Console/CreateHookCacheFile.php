<?php

declare(strict_types = 1);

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

namespace App\Modules\CMS\Console;

use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Services\HookCacheDownloadFileService;
use Illuminate\Console\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class CreateHookCacheFile extends Command
{
    protected $signature = 'hook:create-cache-files';

    protected $description = 'Create cache files for hooks';

    public function handle(): void
    {
        $this->info('Creating hook cache files ...');

        $progressBar = new ProgressBar(new ConsoleOutput());
        $hooksCount  = Hook::query()->count();
        $progressBar->start($hooksCount);

        $this->start($progressBar);

        $progressBar->finish();
    }

    private function start(&$progressBar): void
    {
        Hook::query()->orderBy('id')->chunkById(10, static function ($hooks) use ($progressBar): void {
            foreach ($hooks as $hook) {
                $hookCacheFileService = new HookCacheDownloadFileService($hook);
                $hookCacheFileService->create();

                $progressBar->advance();
            }
        });
    }
}
