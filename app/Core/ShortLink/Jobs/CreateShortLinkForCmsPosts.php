<?php

namespace App\Core\ShortLink\Jobs;

use App\Core\General\Utilities\UrlParser;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\ShortLink\Utilities\EventsUtility;
use App\Modules\CMS\Entities\Post;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Cache;

class CreateShortLinkForCmsPosts
{
    use Dispatchable;

    public function __construct(private readonly LinkShortener $shortener)
    {
    }

    public function handle(): void
    {
        $defaultDomain = DomainUtility::getDefault();
        $postShortLinks = ShortLink::query()
            ->where('entity_type', '=', (new Post)->getMorphClass())
            ->whereNull('source')
            ->pluck('entity_id')->toArray();
        $postsWithoutShortLinks = Post::query()
            ->whereNotIn('id', $postShortLinks)
            ->orderByDesc('created_at')
            ->limit(config('shortLink.maximum_number_link_shortening_per_minute'))
            ->get();

        if ($postsWithoutShortLinks->isEmpty()) {
            $jobsDone = Cache::get(config('shortLink.key_cache_for_shortener_jobs_done'), []);
            $jobsDone[] = self::class;
            Cache::set(config('shortLink.key_cache_for_shortener_jobs_done'), $jobsDone);

            return;
        }

        foreach ($postsWithoutShortLinks as $post) {
            $url = UrlParser::parse($post, setting('post_url_variabled'));

            $dto = new LinkData($url);
            $dto->slug = EventsUtility::getSlug($post);
            $dto->entityType = $post->getMorphClass();
            $dto->entityId = $post->getKey();
            $dto->domainId = $defaultDomain?->id;

            $this->shortener->createAndSkipDuplicateSlug($dto);
        }
    }
}
