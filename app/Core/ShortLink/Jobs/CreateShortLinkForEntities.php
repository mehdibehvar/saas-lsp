<?php

namespace App\Core\ShortLink\Jobs;

use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Cache;

class CreateShortLinkForEntities
{
    use Dispatchable;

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
