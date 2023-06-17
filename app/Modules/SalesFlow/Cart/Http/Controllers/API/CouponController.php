<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\SalesFlow\Cart\Http\Filters\CouponFilter;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);
        $coupons = $apiDto->filterInstance(new CouponFilter());

        if ($request->has('order_by')) {
            $coupons = $coupons->orderBy('id', $request->get('order_by'));
        }

        $coupons = $coupons->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());

        return JsonResponse::success('', ($coupons?->toArray() ?? []));
    }

    public function find(Request $request, $id)
    {
        $apiDTO = APIDTO::fromRequest($request);
        $couponFilter = new CouponFilter();
        $coupons = $couponFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->find($id);

        return JsonResponse::success('', ($coupons?->toArray() ?? []));
    }
}
