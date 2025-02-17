<?php

namespace App\Modules\Marketing\PromotionPosition\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\Marketing\PromotionPosition\Entities\BannerPosition;
use App\Modules\Marketing\PromotionPosition\Http\Resources\Api\V1\BannerPositionSlidesResource;
use Illuminate\Http\Request;

class BannerPositionSlidesController
{
    public function list(BannerPosition $promotionPosition, Request $request)
    {
        $banners = $promotionPosition->banners()
            ->active()
            ->presentable()
            ->orderBy('sort_order')
            ->get();
        return JsonResponse::success('',
            BannerPositionSlidesResource::collection($banners)->resource->toArray()
        );
    }
}
