<?php

namespace App\Core\Location\Http\Controllers\API\V1;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Location\Http\Filters\CityFilter;
use App\Core\Location\Http\Resources\API\V1\CityResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function list(Request $request)
    {
        $apiDTO = APIDTO::fromRequest($request);

        $citiesFilter = (new CityFilter());
        $citiesFilter->select(['*'])
            ->search($request->get('s'))
            ->with(['province.country']);

        $cities = $apiDTO->filterInstance($citiesFilter);

        if ($request->has('order_by')) {
            $cities = $cities->orderBy('id', $request->get('order_by'));
        } else {
            $cities = $cities->orderByDesc('id');
        }

        return JsonResponse::success('', CityResource::collection($cities->paginate()));
    }
}
