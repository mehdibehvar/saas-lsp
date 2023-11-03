<?php

namespace App\Core\ShortLink\Jobs;

use App\Core\General\Utilities\UrlParser;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Cache;

class CreateShortLinkForLmsProducts
{
    use Dispatchable;

    public function __construct(private readonly LinkShortener $shortener)
    {
    }

    public function handle(): void
    {
        $defaultDomain = DomainUtility::getDefault();
        $productShortLinks = ShortLink::query()
            ->where('entity_type', '=', (new Product)->getMorphClass())
            ->where('source', '=', ShortLinkSource::NoUTM)
            ->pluck('entity_id')->toArray();
        $productWithoutShortLinks = Product::query()
            ->whereNotIn('id', $productShortLinks)
            ->orderByDesc('created_at')
            ->limit(config('shortLink.maximum_number_link_shortening_per_minute'))
            ->get();

        if ($productWithoutShortLinks->isEmpty()) {
            $jobsDone = Cache::get(config('shortLink.key_cache_for_shortener_jobs_done'), []);
            $jobsDone[] = self::class;
            Cache::set(config('shortLink.key_cache_for_shortener_jobs_done'), $jobsDone);

            return;
        }

        foreach ($productWithoutShortLinks as $product) {
            $url = UrlParser::parse($product, setting('lms_product_url_variabled'));
            $data = (new LinkData($url))
                ->setSlug('c' . base_convert($product->id, 10, 32))
                ->setEntityType($product->getMorphClass())
                ->setEntityId($product->id)
                ->setDomainId($defaultDomain?->id);

            $this->shortener->createAndSkipDuplicateSlug($data);
        }
    }
}
