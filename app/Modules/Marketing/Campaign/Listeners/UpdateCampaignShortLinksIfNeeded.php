<?php

namespace App\Modules\Marketing\Campaign\Listeners;

use App\Core\General\Utilities\URLTools;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use Illuminate\Support\Facades\Log;

class UpdateCampaignShortLinksIfNeeded
{
    public function __construct(private readonly LinkShortener $shortener)
    {
    }

    public function handle($event)
    {
        /* @var Campaign $campaign */
        $campaign = $event->campaign;
        if ($campaign->landing_url == $event->beforeUpdate->landing_url) {
            return;
        }
        $url = $campaign->landing_url;
        $utmCampaign = $campaign->slug;
        foreach ($campaign->shortLinks as $shortLink) {
            $url = URLTools::addQueryParams($url, ['utm_campaign' => $utmCampaign, 'utm_source' => $shortLink->source->value]);
            $linkData = (new LinkData($url))
                ->setEntityType($campaign->getMorphClass())
                ->setEntityId($campaign->id)
                ->setSource($shortLink->source)
                ->setCreatorId($shortLink->created_by)
                ->setDomainId($shortLink->domain_id);

            try {
                $this->shortener->update($shortLink, $linkData);
            } catch (ShortenerExceptions $e) {
                Log::error($e->getMessage(), array_merge(
                    $linkData->toArray(),
                    debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
                ));
            }
        }
    }
}
