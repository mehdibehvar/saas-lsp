<?php

namespace App\Modules\Marketing\PromotionPosition\Http\Controllers;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\CustomStatus\Validators\CreateOrUpdateCustomStatusValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Marketing\PromotionPosition\Entities\PromotionPosition;
use App\Modules\Marketing\PromotionPosition\Enums\PromotionPositionBannerType;
use App\Modules\Marketing\PromotionPosition\Enums\PromotionPositionContainer;
use App\Modules\Marketing\PromotionPosition\Http\Filters\PromotionPositionFilter;
use App\Modules\Marketing\PromotionPosition\Validators\CreateOrUpdatePromotionPositionValidator;
use Illuminate\Http\Request;

class PromotionPositionController
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');

        $promotionPositions = (new PromotionPositionFilter)
            ->search($request->get('s'))
            ->paginate($pageSize);

        $containers = PromotionPositionContainer::persianList();
        $bannerTypes = PromotionPositionBannerType::persianList();

        return WebResponse::view('modules.marketing.promotion-position.list', get_defined_vars());
    }


    public function save(Request $request)
    {
        $storePromotionPositionValidator = CreateOrUpdatePromotionPositionValidator::validateOrFail($request->all());
        if ($request->filled('promotion_position_id')) {
            $promotionPosition = PromotionPosition::find($request->get('promotion_position_id'));
            $promotionPosition->update($storePromotionPositionValidator->validated());
        } else {
            PromotionPosition::create($storePromotionPositionValidator->validated());
        }
        return JsonResponse::success('جایگاه های پروموشن با موفقیت ذخیره شد.');
    }

    public function delete(PromotionPosition $promotionPosition)
    {
        $promotionPosition->delete();

        return JsonResponse::success('جایگاه های پروموشن مورد نظر با موفقیت حذف شد.');
    }
}
