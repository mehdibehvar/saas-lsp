<?php

namespace App\Modules\Marketing\BannerPosition\Http\Transformers\V3\Admin;

use App\Services\FilterBuilderService;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use App\Modules\Marketing\BannerPosition\Entities\BannerPosition;

class BannerPositionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'banners',
    ];

    protected array $additionalFields = [
        'active_slides_url',
        'inactive_slides_url',
    ];

    /** You can un-comment fields that want never present:
     * protected array $hiddenFieldsInTransformMany = [
     * 'id',
     * 'slug',
     * 'container',
     * 'banner_type',
     * 'name_fa',
     * 'name_en',
     * ];*/

    /** You can un-comment fields that want never present:
     * protected array $hiddenFieldsInTransformOne = [
     * 'id',
     * 'slug',
     * 'container',
     * 'banner_type',
     * 'name_fa',
     * 'name_en',
     * ];*/

    /** You can un-comment fields that want never present:
     * protected array $blackListFields = [
     * 'id',
     * 'slug',
     * 'container',
     * 'banner_type',
     * 'name_fa',
     * 'name_en',
     * ];*/

    public function includeBanners(BannerPosition $bannerPosition): Collection
    {
        $banners = $bannerPosition->banners;

        return $this->collection($banners, new BannerPositionSlidesTransformer($this->request), 'banners');
    }

    public function addActiveSlidesUrl(BannerPosition $bannerPosition): string
    {
        return $this->buildSlidesUrlByActiveStatus($bannerPosition, true);
    }

    public function addInActiveSlidesUrl(BannerPosition $bannerPosition): string
    {
        return $this->buildSlidesUrlByActiveStatus($bannerPosition, false);
    }

    private function buildSlidesUrlByActiveStatus(BannerPosition $bannerPosition, bool $isActive): string
    {
        $filterBuilder = new FilterBuilderService(
            baseUrl: safe_route(
                name: 'marketing.banner-position.banner.list',
                parameters: [
                    'id' => $bannerPosition->id,
                ]
            )
        );

        return $filterBuilder
            ->addComparisonFilter('banner_position_id', '=', $bannerPosition->id)
            ->addComparisonFilter('is_active', '=', $isActive)
            ->buildUrl();
    }
}
