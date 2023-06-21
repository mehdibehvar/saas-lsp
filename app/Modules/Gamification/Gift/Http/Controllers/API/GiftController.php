<?php

namespace App\Modules\Gamification\Gift\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Gamification\Gift\Http\Filters\GiftFilter;
use Illuminate\Http\Request;

class GiftController extends Controller
{
    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);
        $gifts = $apiDto->filterInstance(new GiftFilter());

        if ($request->has('order_by')) {
            $gifts = $gifts->orderBy('id', $request->get('order_by'));
        }

        $gifts = $gifts->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());

        return JsonResponse::success('', ($gifts?->toArray() ?? []));
    }

    public function find(Request $request, $id)
    {
        $apiDTO = APIDTO::fromRequest($request);
        $giftFilter = new GiftFilter();
        $gifts = $giftFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->find($id);

        return JsonResponse::success('', ($gifts?->toArray() ?? []));
    }
}
