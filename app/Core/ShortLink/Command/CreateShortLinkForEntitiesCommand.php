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

namespace App\Core\ShortLink\Command;

use App\Core\ShortLink\Jobs\CreateShortLinkForCmsPosts;
use App\Core\ShortLink\Jobs\CreateShortLinkForHlmsCourses;
use App\Core\ShortLink\Jobs\CreateShortLinkForLmsProducts;
use App\Core\ShortLink\Jobs\CreateShortLinkForSupportTopics;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class CreateShortLinkForEntitiesCommand extends Command
{
    protected $signature = 'shortlink:create-for-entities';

    protected $description = 'Create shortlink for entities';

    protected array $map = [
        CreateShortLinkForHlmsCourses::class,
        CreateShortLinkForLmsProducts::class,
        CreateShortLinkForCmsPosts::class,
        CreateShortLinkForSupportTopics::class,
    ];

    public function handle(): void
    {
        if (!LinkShortener::isActive()) {
            return;
        }

        $jobsDone = Cache::get(config('shortLink.key_cache_for_shortener_jobs_done'), []);
        foreach ($this->map as $job) {
            if (\in_array($job, $jobsDone, true)) {
                continue;
            }

            $job::dispatch(resolve(LinkShortener::class));

            return;
        }
    }
}
