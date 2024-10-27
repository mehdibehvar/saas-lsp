<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Marketing\Campaign\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\ShortLink\Services\LinkShortener\LinkShortenerManager;
use App\Modules\Marketing\Campaign\DTOs\CampaignData;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\Marketing\Campaign\Events\CampaignUpdated;
use App\Modules\Marketing\Campaign\Http\Filters\CampaginFilter;
use App\Modules\Marketing\Campaign\Http\Requests\CreateCampaignRequest;
use App\Modules\Marketing\Campaign\Http\Requests\UpdateCampaignRequest;
use App\Modules\Marketing\Campaign\Mappers\CampaignMapper;
use App\Modules\Marketing\Campaign\Validators\CampaignValidator;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CampaignController
{
    public function __construct(
        private readonly LinkShortenerManager $linkShortenerManager
    )
    {

    }

    public function list(Request $request)
    {
        $campaigns = (new CampaginFilter())
            ->with(['coupons'])
            ->search($request->get('s'))
            ->latest()
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'))
        ;

        return WebResponse::view(
            'modules.marketing.campaign.list',
            compact('campaigns')
        );
    }

    public function add()
    {
        $defaultCouponType = CouponType::PERCENT->value;

        return WebResponse::view(
            'modules.marketing.campaign.form',
            compact('defaultCouponType')
        );
    }

    public function edit(Campaign $campaign)
    {
        $defaultCouponType = CouponType::PERCENT->value;
        $coupon            = $campaign->findPrimaryCoupon();
        $shortLinks        = $campaign->shortLinks;
        $sources           = ShortLinkSource::cases();
        $clicks = $this->linkShortenerManager->getClicks(
            $shortLinks->pluck('provider_id')->toArray(),
            config('shortLink.timeout_for_click_statistics')
        );

        $couponEntities = $coupon?->couponEntities()->with('entity')->get();

        return WebResponse::view(
            'modules.marketing.campaign.form',
            compact('defaultCouponType', 'campaign', 'coupon', 'sources', 'couponEntities', 'shortLinks', 'clicks')
        );
    }

    public function create(Campaign $campaign, CreateCampaignRequest $request)
    {
        $data = CampaignMapper::requestMap($request);
        $campaign = CampaignMapper::entityMap($data, $campaign);
        $campaign->save();

        return JsonResponse::success(
            'کمپین با موفقیت ذخیره شد',
            [
                'backUrl' => route('marketing.campaign.edit', $campaign->id),
            ]
        );
    }

    public function update(Campaign $campaign, UpdateCampaignRequest $request)
    {
        $beforeUpdate = clone $campaign;
        $data = CampaignMapper::requestMap($request);
        $campaign = CampaignMapper::entityMap($data, $campaign);
        $campaign->save();

        event(new CampaignUpdated($campaign, $beforeUpdate, Auth::user()));

        return JsonResponse::success(
            'کمپین با موفقیت ذخیره شد',
            [
                'backUrl' => route('marketing.campaign.edit', $campaign->id),
            ]
        );
    }

    public function delete(Campaign $campaign)
    {
        $campaign->shortLinks()->delete();
        $campaign->coupons()->delete();
        $campaign->delete();

        return JsonResponse::success('کمپین با موفقیت حذف شد.');
    }

    public function toggleActive(Campaign $campaign)
    {
        $campaign->is_active = !$campaign->is_active;
        $campaign->save();

        return JsonResponse::success('کمپین با موفقیت بروزرسانی شد.');
    }
}
