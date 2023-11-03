<?php

namespace App\Core\ShortLink\Jobs;

use App\Core\General\Utilities\UrlParser;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Modules\HLMS\Entities\Course;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Cache;

class CreateShortLinkForHlmsCourses
{
    use Dispatchable;

    public function __construct(private readonly LinkShortener $shortener)
    {
    }

    public function handle(): void
    {
        $defaultDomain = DomainUtility::getDefault();
        $courseShortLinks = ShortLink::query()
            ->where('entity_type', '=', (new Course)->getMorphClass())
            ->where('source', '=', ShortLinkSource::NoUTM)
            ->pluck('entity_id')->toArray();
        $coursesWithoutShortLinks = Course::query()
            ->whereNotIn('id', $courseShortLinks)
            ->orderByDesc('created_at')
            ->limit(config('shortLink.maximum_number_link_shortening_per_minute'))
            ->get();

        if ($coursesWithoutShortLinks->isEmpty()) {
            $jobsDone = Cache::get(config('shortLink.key_cache_for_shortener_jobs_done'), []);
            $jobsDone[] = self::class;
            Cache::set(config('shortLink.key_cache_for_shortener_jobs_done'), $jobsDone);

            return;
        }

        foreach ($coursesWithoutShortLinks as $course) {
            $url = UrlParser::parse($course, setting('hlms_course_url_variabled'));
            $data = (new LinkData($url))
                ->setSlug('h' . base_convert($course->id, 10, 32))
                ->setEntityType($course->getMorphClass())
                ->setEntityId($course->id)
                ->setDomainId($defaultDomain?->id);

            $this->shortener->createAndSkipDuplicateSlug($data);
        }
    }
}
