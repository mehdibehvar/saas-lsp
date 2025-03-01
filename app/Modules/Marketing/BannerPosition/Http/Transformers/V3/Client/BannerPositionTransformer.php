<?php

declare(strict_types=1);

namespace App\Modules\Marketing\BannerPosition\Http\Transformers\V3\Client;

use App\Modules\Marketing\BannerPosition\Entities\BannerPosition;
use App\Services\FilterBuilderService;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;

class BannerPositionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'banners',
    ];

    protected array $additionalFields = [
        'banner_slides_url',
    ];

    /** You can un-comment fields that want never present:
        'name_en',
    ];*/

    /** You can un-comment fields that want never present:
        'name_en',
    ];*/

    /** You can un-comment fields that want never present:
        'name_en',
    ];*/
    public function includeBanners(BannerPosition $bannerPosition): Collection
    {
        $banners = $bannerPosition->banners;

        return $this->collection($banners, new BannerPositionSlidesTransformer($this->request), 'banners');
    }

    /**
     * Create URL for retrieving banner slides.
     */
    public function addBannerSlidesUrl(BannerPosition $bannerPosition): string
    {
        $bannerSlidesUrlFilter = new FilterBuilderService(
            safe_route('marketing.banner-position.banner.list', [
                'id' => $bannerPosition->id,
            ])
        );

        return $bannerSlidesUrlFilter
            ->addComparisonFilter('banner_position_id', '=', $bannerPosition->id)
            ->addComparisonFilter('is_active', '=', 1)
            ->buildUrl();
    }
}
