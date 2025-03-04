<?php

declare(strict_types=1);

namespace App\Modules\Marketing\BannerPosition\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\Marketing\BannerPosition\Entities\BannerPosition;
use App\Modules\Marketing\BannerPosition\Http\Resources\Api\V1\BannerPositionSlidesResource;
use Illuminate\Http\Request;

class BannerPositionSlidesController
{
    public function list(BannerPosition $bannerPosition, Request $request)
    {
        $banners = $bannerPosition->banners()
            ->active()
            ->presentable()
            ->orderBy('sort_order')
            ->get();

        return JsonResponse::success(
            '',
            BannerPositionSlidesResource::collection($banners)->resource->toArray()
        );
    }
}
