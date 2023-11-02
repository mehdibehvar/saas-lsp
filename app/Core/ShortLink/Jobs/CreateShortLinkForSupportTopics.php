<?php

namespace App\Core\ShortLink\Jobs;

use App\Core\General\Utilities\UrlParser;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Modules\Support\Entities\Topic;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Cache;

class CreateShortLinkForSupportTopics
{
    use Dispatchable;

    public function __construct(private readonly LinkShortener $shortener)
    {
    }

    public function handle(): void
    {
        $defaultDomain = DomainUtility::getDefault();
        $topicShortLinks = ShortLink::query()
            ->where('entity_type', '=', (new Topic)->getMorphClass())
            ->where('source', '=', ShortLinkSource::NoUTM)
            ->pluck('entity_id')->toArray();
        $topicWithoutShortLinks = Topic::query()
            ->whereNotIn('id', $topicShortLinks)
            ->orderByDesc('created_at')
            ->limit(config('shortLink.maximum_number_link_shortening_per_minute'))
            ->get();

        if ($topicWithoutShortLinks->isEmpty()) {
            $jobsDone = Cache::get(config('shortLink.key_cache_for_shortener_jobs_done'), []);
            $jobsDone[] = self::class;
            Cache::set(config('shortLink.key_cache_for_shortener_jobs_done'), $jobsDone);

            return;
        }

        foreach ($topicWithoutShortLinks as $topic) {
            $url = UrlParser::parse($topic, setting('support_topic_url_variabled'));
            $data = (new LinkData($url))
                ->setSlug('t' . base_convert($topic->id, 10, 32))
                ->setEntityType($topic->getMorphClass())
                ->setEntityId($topic->id)
                ->setDomainId($defaultDomain?->id);

            $this->shortener->createAndSkipDuplicateSlug($data);
        }
    }
}
