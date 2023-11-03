<?php

namespace App\Core\ShortLink\Jobs;

use App\Core\General\Utilities\UrlParser;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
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
            ->where('source', '=', ShortLinkSource::NoUTM)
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
            $data = (new LinkData($url))
                ->setSlug('p' . base_convert($post->id, 10, 32))
                ->setEntityType($post->getMorphClass())
                ->setEntityId($post->id)
                ->setDomainId($defaultDomain?->id);

            $this->shortener->createAndSkipDuplicateSlug($data);
        }
    }
}
