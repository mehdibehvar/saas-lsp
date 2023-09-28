<?php

namespace App\Core\Location\Http\Controllers;

use App\Core\Location\Http\Filters\CityFilter;
use App\Core\Location\Http\Resources\CityResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function list(Request $request)
    {
        if ($request->ajax()){
            $addresses = (new CityFilter)
                ->select(['*'])
                ->search($request->get('s'))
                ->with(['province.country'])
                ->paginate();

            return CityResource::collection($addresses);
        }
    }
}
