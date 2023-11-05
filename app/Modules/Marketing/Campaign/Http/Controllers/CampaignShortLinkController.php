<?php

namespace App\Modules\Marketing\Campaign\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\URLTools;
use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\User\Facades\UserService;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\Marketing\Campaign\Validators\CampaignShortLinkValidator;
use Illuminate\Http\Request;

class CampaignShortLinkController
{
    public function __construct(private readonly LinkShortener $shortener)
    {
    }

    public function store(Campaign $campaign, Request $request)
    {
        $validator = CampaignShortLinkValidator::validateOrFail($request->all());
        $user = UserService::user();
        $url = $campaign->landing_url;
        $utmCampaign = $campaign->slug;
        $defaultDomain = DomainUtility::getDefault();
        $campaignShortLinks = $campaign->shortLinks;

        foreach ($validator->get('sources') as $source) {
            $url = URLTools::addQueryParams($url, ['utm_campaign' => $utmCampaign, 'utm_source' => $source]);
            if ($campaignShortLinks->where('url', '=', $url)->first()) {
                continue;
            }
            $linkData = (new LinkData($url))
                ->setEntityType($campaign->getMorphClass())
                ->setEntityId($campaign->id)
                ->setSource(ShortLinkSource::from($source))
                ->setCreatorId($user->id)
                ->setDomainId($defaultDomain?->id);

            try {
                $this->shortener->create($linkData);
            } catch (ShortenerExceptions $e) {
                return JsonResponse::error($e->getMessage());
            }
        }

        return JsonResponse::success('لینک های شما با موفقیت کوتاه شد');
    }
}
