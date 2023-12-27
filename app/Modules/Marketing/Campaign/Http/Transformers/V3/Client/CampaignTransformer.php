<?php

namespace App\Modules\Marketing\Campaign\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CouponTransformer;
use App\Core\ShortLink\Http\Transformers\V3\Client\ShortLinkTransformer;
use App\Modules\Marketing\UtmLog\Http\Transformers\V3\Client\UtmLogTransformer;

class CampaignTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'coupons',
		'shortLinks',
		'utmLogs',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'title',
		'slug',
		'landing_url',
		'is_active',
		'starts_at',
		'ends_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'title',
		'slug',
		'landing_url',
		'is_active',
		'starts_at',
		'ends_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'title',
		'slug',
		'landing_url',
		'is_active',
		'starts_at',
		'ends_at',
	];*/

    public function includeCoupons(Campaign $campaign): Collection
    {
        $coupons = $campaign->coupons;

        return $this->collection($coupons, new CouponTransformer($this->request), 'coupons');
    }
    public function includeShortLinks(Campaign $campaign): Collection
    {
        $shortLinks = $campaign->shortLinks;

        return $this->collection($shortLinks, new ShortLinkTransformer($this->request), 'shortLinks');
    }
    public function includeUtmLogs(Campaign $campaign): Collection
    {
        $utmLogs = $campaign->utmLogs;

        return $this->collection($utmLogs, new UtmLogTransformer($this->request), 'utmLogs');
    }

}
