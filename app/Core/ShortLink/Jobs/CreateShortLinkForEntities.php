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
        $jobsDone = Cache::get('link_shortener_jobs_is_done', []);
        $job = collect($this->map)->diff($jobsDone)->first();
        $job::dispatch(resolve(LinkShortener::class));
    }
}
