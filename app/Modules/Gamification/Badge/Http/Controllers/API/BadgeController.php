<?php

namespace App\Modules\Gamification\Badge\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Gamification\Badge\Http\Filters\BadgeFilter;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);
        $badges = $apiDto->filterInstance(new BadgeFilter());

        if ($request->has('order_by')) {
            $badges = $badges->orderBy('id', $request->get('order_by'));
        }

        $badges = $badges->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());

        return JsonResponse::success('', ($badges?->toArray() ?? []));
    }

    public function find(Request $request, $id)
    {
        $apiDTO = APIDTO::fromRequest($request);
        $badgeFilter = new BadgeFilter();
        $badges = $badgeFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->find($id);

        return JsonResponse::success('', ($badges?->toArray() ?? []));
    }
}
