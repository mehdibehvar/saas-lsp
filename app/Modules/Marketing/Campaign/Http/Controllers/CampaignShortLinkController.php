<?php

namespace App\Modules\Marketing\Campaign\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\URLTools;
use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\Marketing\Campaign\Validators\CampaignShortLinkUpdateValidator;
use App\Modules\Marketing\Campaign\Validators\CampaignShortLinkValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CampaignShortLinkController
{
    public function __construct(private readonly LinkShortener $shortener)
    {
    }

    public function store(Campaign $campaign, Request $request)
    {
        $validator = CampaignShortLinkValidator::validateOrFail($request->all());
        $user = Auth::user();
        $url = $campaign->landing_url;
        $utmCampaign = $campaign->slug;
        $defaultDomain = DomainUtility::getDefault();
        $campaignShortLinks = $campaign->shortLinks;

        $budgets = array_values(array_filter($validator->get('budgets')));
        foreach ($validator->get('sources') as $key => $source) {
            $url = URLTools::addQueryParams($url, ['utm_campaign' => $utmCampaign, 'utm_source' => $source]);
            if ($campaignShortLinks->where('url', '=', $url)->first()) {
                continue;
            }

            $dto = new LinkData($url);
            $dto->entityType = $campaign->getMorphClass();
            $dto->entityId = $campaign->getKey();
            $dto->source = ShortLinkSource::from($source);
            $dto->creatorId = $user->id;
            $dto->domainId = $defaultDomain?->id;
            $dto->budget = $budgets[$key] ?? null;

            try {
                $this->shortener->create($dto);
            } catch (ShortenerExceptions $e) {
                return JsonResponse::error($e->getMessage());
            }
        }

        return JsonResponse::success('لینک های شما با موفقیت کوتاه شد');
    }

    public function update(Campaign $campaign, Request $request)
    {
        $validator = CampaignShortLinkUpdateValidator::validateOrFail($request->all());
        $user = UserService::user();
        $url = $campaign->landing_url;
        $utmCampaign = $campaign->slug;
        $source = $validator->get('source');
        $url = URLTools::addQueryParams($url, ['utm_campaign' => $utmCampaign, 'utm_source' => $source]);
        $defaultDomain = DomainUtility::getDefault();
        $campaignShortLink = $campaign->shortLinks()->where('id', $validator->get('short_link_id'))->first();

        if (! $campaignShortLink) {
            return JsonResponse::error('لینک کوتاه شده پیدا نشد.');
        }

        $dto = new LinkData($url);
        $dto->entityType = $campaign->getMorphClass();
        $dto->entityId = $campaign->getKey();
        $dto->source = ShortLinkSource::from($source);
        $dto->creatorId = $user->id;
        $dto->domainId = $defaultDomain?->id;
        $dto->budget = $validator->get('budget');

        try {
            $this->shortener->update($campaignShortLink, $dto);
        } catch (ShortenerExceptions $e) {
            return JsonResponse::error($e->getMessage());
        }

        return JsonResponse::success('با موفقیت انجام شد');
    }
}
