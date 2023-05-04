<?php

namespace App\Core\Bank\Http\Controllers\API\V1;

use App\Core\Bank\Http\Filters\BankFilter;
use App\Core\Bank\Http\Resources\API\V1\BankResource;
use App\Core\Location\Http\Resources\API\V1\CityResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BankController extends Controller
{
    public function list(Request $request)
    {
        $banks = (new BankFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->latest()
            ->paginate();

        return BankResource::collection($banks);
    }
}
