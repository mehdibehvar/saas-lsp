<?php

namespace App\Core\ShortLink\Command;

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
            if (in_array($job, $jobsDone)) {
                continue;
            }

            $job::dispatch(resolve(LinkShortener::class));
            return;
        }
    }
}
