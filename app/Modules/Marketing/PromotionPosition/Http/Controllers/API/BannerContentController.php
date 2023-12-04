<?php

namespace App\Modules\Marketing\PromotionPosition\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\Marketing\PromotionPosition\Entities\PromotionPosition;
use App\Modules\Marketing\PromotionPosition\Http\Resources\Api\V1\BannerContentResource;
use Illuminate\Http\Request;

class BannerContentController
{
    public function list(PromotionPosition $promotionPosition, Request $request)
    {
        $banners = $promotionPosition->banners()->active()->presentable()->orderBy('sort_order')->get();
        return JsonResponse::success('',
            BannerContentResource::collection($banners)->resource->toArray()
        );
    }
}
