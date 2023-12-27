<?php

namespace App\Modules\Marketing\PromotionPosition\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Marketing\PromotionPosition\Entities\PromotionPosition;
use App\Modules\Marketing\PromotionPosition\Http\Transformers\V3\Client\BannerContentTransformer;

class PromotionPositionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'banners',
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

    public function includeBanners(PromotionPosition $promotionPosition): Collection
    {
        $banners = $promotionPosition->banners;

        return $this->collection($banners, new BannerContentTransformer($this->request), 'banners');
    }

}
