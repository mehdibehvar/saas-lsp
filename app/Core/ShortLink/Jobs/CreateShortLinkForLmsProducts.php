<?php

namespace App\Core\ShortLink\Jobs;

use App\Core\General\Utilities\UrlParser;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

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
            ->limit(60)
            ->get();

        if ($productWithoutShortLinks->isEmpty()) {
            $jobsDone = Cache::get('link_shortener_jobs_is_done', []);
            $jobsDone[] = self::class;
            Cache::set('link_shortener_jobs_is_done', $jobsDone);

            return;
        }

        foreach ($productWithoutShortLinks as $product) {
            $url = UrlParser::parse($product, setting('lms_product_url_variabled'));
            $data = (new LinkData($url))
                ->setSlug('c' . base_convert($product->id, 10, 32))
                ->setEntityType($product->getMorphClass())
                ->setEntityId($product->id)
                ->setDomainId($defaultDomain->id);

            try {
                $this->shortener->create($data);
                continue;
            } catch (ShortenerExceptions $e) {
            }

            // If the link is not created for any reason,
            // we will try to shorten the link once again without specifying the slug
            try {
                $data->setSlug(null);
                $this->shortener->create($data);
            } catch (ShortenerExceptions $e) {
                Log::error($e->getMessage(), array_merge(
                    $data->toArray(),
                    debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
                ));
            }
        }
    }
}
