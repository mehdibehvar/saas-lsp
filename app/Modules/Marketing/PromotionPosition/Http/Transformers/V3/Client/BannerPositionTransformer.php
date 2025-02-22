<?php

namespace App\Modules\Marketing\PromotionPosition\Http\Transformers\V3\Client;

use App\Services\FilterBuilderService;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use App\Modules\Marketing\PromotionPosition\Entities\BannerPosition;

class BannerPositionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'banners',
	];

    protected array $additionalFields =[
        'banner_slides_url'
    ];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'slug',
		'container',
		'banner_type',
		'name_fa',
		'name_en',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'slug',
		'container',
		'banner_type',
		'name_fa',
		'name_en',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'slug',
		'container',
		'banner_type',
		'name_fa',
		'name_en',
	];*/

    public function includeBanners(BannerPosition $bannerPosition): Collection
    {
        $banners = $bannerPosition->banners;

        return $this->collection($banners, new BannerPositionSlidesTransformer($this->request), 'banners');
    }

    /**
     * Create URL for retrieving banner slides.
     *
     * @param BannerPosition $bannerPosition
     * @return string
     */
    public function addBannerSlidesUrl(BannerPosition $bannerPosition): string
    {
        $bannerSlidesUrlFilter = new FilterBuilderService(
            safe_route('marketing.banner-position.banner.list',['id' =>$bannerPosition->id])
        );

        return $bannerSlidesUrlFilter
            ->addComparisonFilter('banner_position_id', '=', $bannerPosition->id)
            ->addComparisonFilter('is_active','=', 1)
            ->buildUrl();
    }
}
