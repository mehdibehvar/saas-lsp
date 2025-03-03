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
}
