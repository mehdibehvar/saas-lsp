<?php

namespace App\Modules\Marketing\Campaign\Http\Transformers\V3\Admin;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Utilities\CouponUtility;
use App\Transformers\BaseTransformer;
use App\Transformers\PriceTransformer;
use League\Fractal\Resource\Collection;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Admin\CouponTransformer;
use App\Core\ShortLink\Http\Transformers\V3\Admin\ShortLinkTransformer;
use App\Modules\Marketing\UtmLog\Http\Transformers\V3\Admin\UtmLogTransformer;

class CampaignTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'coupons',
        'shortLinks',
        'utmLogs',
    ];

    protected array $additionalFields = [
        'discount_amount',
    ];

    protected array $fieldsTransformer = [
        'min_cart_price' => PriceTransformer::class
    ];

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

    public function addDiscountAmount(Campaign $campaign): array|Collection|string
    {
        if ($campaign->coupon_type === 'percent') {
            return "{$campaign->coupon_value}٪ تخفیف";
        }

        return (new PriceTransformer($this->request))->transform($campaign->coupon_value);
    }

}
