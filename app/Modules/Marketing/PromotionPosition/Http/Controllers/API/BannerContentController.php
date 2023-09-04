<?php

namespace App\Modules\Marketing\PromotionPosition\Http\Controllers\API;

use App\Core\Attachment\Entities\Attachment;
use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use App\Core\CustomStatus\Http\Filters\CustomStatusFilter;
use App\Core\CustomStatus\Validators\CreateOrUpdateCustomStatusValidator;
use App\Core\Platform\Icon\Entities\Icon;
use App\Core\SuperType\Entities\SuperType;
use App\Core\SuperType\Http\Filters\SuperTypeFilter;
use App\Core\SuperType\Validator\SuperTypeValidator;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Marketing\PromotionPosition\Entities\BannerContent;
use App\Modules\Marketing\PromotionPosition\Entities\PromotionPosition;
use App\Modules\Marketing\PromotionPosition\Http\Resources\Api\V1\BannerContentResource;
use App\Modules\Marketing\PromotionPosition\Validators\CreateOrUpdateBannerContentValidator;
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
