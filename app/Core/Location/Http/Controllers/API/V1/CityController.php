<?php

namespace App\Core\Location\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Location\Entities\City;
use App\Core\Location\Entities\Province;
use App\Core\Location\Http\Filters\AddressFilter;
use App\Core\Location\Http\Filters\CityFilter;
use App\Core\Location\Http\Resources\API\V1\AddressResource;
use App\Core\Location\Http\Resources\API\V1\CityResource;
use App\Core\Location\Validators\API\V1\CreateAddressValidator;
use App\Core\Location\Validators\API\V1\UpdateAddressValidator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function list(Request $request)
    {
        $addresses = (new CityFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->with(['province.country'])
            ->latest()
            ->paginate();

        return CityResource::collection($addresses);
    }
}
